<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(array $attributes = []): User
    {
        return User::create(array_merge([
            'name' => 'Test User',
            'email' => 'user@example.com',
            'password' => 'Password123',
            'status' => 'active',
        ], $attributes));
    }

    public function test_guests_are_redirected_from_dashboard_to_login(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_login_page_renders(): void
    {
        $this->get(route('login'))->assertOk();
    }

    public function test_dashboard_and_profile_pages_render_for_authenticated_user(): void
    {
        $user = $this->makeUser();

        $this->actingAs($user)->get(route('dashboard'))->assertOk();
        $this->actingAs($user)->get(route('profile.edit'))->assertOk();
    }

    public function test_active_user_can_login_and_is_redirected_to_dashboard(): void
    {
        $user = $this->makeUser();

        $response = $this->post(route('login.attempt'), [
            'email' => $user->email,
            'password' => 'Password123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
        $this->assertNotNull($user->fresh()->last_login_at);
    }

    public function test_inactive_user_cannot_login(): void
    {
        $user = $this->makeUser(['status' => 'inactive']);

        $response = $this->from(route('login'))->post(route('login.attempt'), [
            'email' => $user->email,
            'password' => 'Password123',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_user_can_logout(): void
    {
        $user = $this->makeUser();

        $response = $this->actingAs($user)->post(route('logout'));

        $response->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_user_without_permission_cannot_view_user_accounts(): void
    {
        $user = $this->makeUser();

        $this->actingAs($user)->get(route('users.index'))->assertForbidden();
    }

    public function test_admin_with_permission_can_create_a_user(): void
    {
        $permission = Permission::create([
            'name' => 'Create Users',
            'slug' => 'users.create',
            'module' => 'users',
        ]);

        $role = Role::create([
            'name' => 'Admin',
            'slug' => 'admin',
        ]);
        $role->permissions()->attach($permission);

        $admin = $this->makeUser([
            'role_id' => $role->id,
            'email' => 'admin@example.com',
        ]);

        $response = $this->actingAs($admin)->post(route('users.store'), [
            'name' => 'Reception User',
            'email' => 'reception@example.com',
            'phone' => '03001112222',
            'role_id' => $role->id,
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
            'status' => 'active',
        ]);

        $response->assertRedirect(route('users.index'));
        $this->assertDatabaseHas('users', [
            'email' => 'reception@example.com',
            'role_id' => $role->id,
            'status' => 'active',
        ]);
    }

    public function test_super_admin_has_all_permissions(): void
    {
        $role = Role::create([
            'name' => 'Super Admin',
            'slug' => 'super-admin',
            'is_system' => true,
        ]);

        $user = $this->makeUser(['role_id' => $role->id]);

        $this->assertTrue($user->hasPermission('roles.update'));
        $this->assertTrue($user->hasPermission('payments.delete'));
    }

    public function test_password_reset_link_is_sent(): void
    {
        Notification::fake();

        $user = $this->makeUser();

        $response = $this->post(route('password.email'), [
            'email' => $user->email,
        ]);

        $response->assertSessionHasNoErrors();
        Notification::assertSentTo($user, ResetPassword::class);
    }

    public function test_user_can_update_their_profile(): void
    {
        $user = $this->makeUser();

        $response = $this->actingAs($user)->patch(route('profile.update'), [
            'name' => 'Updated Name',
            'email' => 'updated@example.com',
            'phone' => '03005556666',
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Updated Name',
            'email' => 'updated@example.com',
        ]);
    }
}
