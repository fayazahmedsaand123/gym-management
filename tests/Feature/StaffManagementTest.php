<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StaffManagementTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $role = Role::create([
            'name' => 'Super Admin',
            'slug' => 'super-admin',
            'is_system' => true,
        ]);

        return User::create([
            'name' => 'Staff Admin',
            'email' => 'staff-admin@example.com',
            'password' => 'Password123',
            'status' => 'active',
            'role_id' => $role->id,
        ]);
    }

    private function makeUser(string $email = 'staff-user@example.com'): User
    {
        return User::create([
            'name' => 'Staff User',
            'email' => $email,
            'password' => 'Password123',
            'status' => 'active',
        ]);
    }

    private function makeStaff(array $attributes = []): Staff
    {
        return Staff::create(array_merge([
            'staff_code' => 'STF-00001',
            'name' => 'Nadia Kamran',
            'email' => 'nadia@example.com',
            'phone' => '03001234567',
            'designation' => 'Operations Manager',
            'salary' => 75000,
            'joining_date' => '2026-01-01',
            'status' => 'active',
        ], $attributes));
    }

    public function test_staff_index_lists_filters_and_summarizes_staff(): void
    {
        $admin = $this->admin();
        $this->makeStaff();
        $this->makeStaff([
            'staff_code' => 'STF-00002',
            'name' => 'Kashif Mehmood',
            'email' => 'kashif@example.com',
            'designation' => 'Front Desk Executive',
            'status' => 'inactive',
        ]);

        $this->actingAs($admin)->get(route('staff.index'))
            ->assertOk()
            ->assertSee('Nadia Kamran')
            ->assertSee('Kashif Mehmood')
            ->assertSee('STF-00001')
            ->assertSee('Monthly payroll');

        $this->actingAs($admin)->get(route('staff.index', ['search' => 'Kashif']))
            ->assertOk()
            ->assertSee('Kashif Mehmood')
            ->assertDontSee('Nadia Kamran');

        $this->actingAs($admin)->get(route('staff.index', ['status' => 'inactive']))
            ->assertOk()
            ->assertSee('Kashif Mehmood')
            ->assertDontSee('Nadia Kamran');
    }

    public function test_staff_can_be_created_with_a_linked_user(): void
    {
        $admin = $this->admin();
        $user = $this->makeUser();

        $response = $this->actingAs($admin)->post(route('staff.store'), [
            'user_id' => $user->id,
            'name' => 'Nadia Kamran',
            'email' => 'nadia@example.com',
            'phone' => '03001234567',
            'designation' => 'Operations Manager',
            'salary' => 75000,
            'joining_date' => '2026-01-01',
            'status' => 'active',
        ]);

        $staff = Staff::firstOrFail();

        $response->assertRedirect(route('staff.show', $staff));
        $this->assertSame('STF-00001', $staff->staff_code);
        $this->assertSame($user->id, $staff->user_id);
        $this->assertSame('75000.00', $staff->salary);
    }

    public function test_staff_requires_unique_email_and_user_account(): void
    {
        $admin = $this->admin();
        $user = $this->makeUser();
        $this->makeStaff(['user_id' => $user->id]);

        $this->actingAs($admin)
            ->from(route('staff.create'))
            ->post(route('staff.store'), [
                'user_id' => $user->id,
                'name' => 'Another Staff',
                'email' => 'nadia@example.com',
                'phone' => '03009999999',
                'designation' => 'Receptionist',
                'salary' => 40000,
                'joining_date' => '2026-02-01',
                'status' => 'active',
            ])
            ->assertSessionHasErrors(['email', 'user_id']);
    }

    public function test_staff_can_be_updated_and_unlinked(): void
    {
        $admin = $this->admin();
        $user = $this->makeUser();
        $staff = $this->makeStaff(['user_id' => $user->id]);

        $response = $this->actingAs($admin)->put(route('staff.update', $staff), [
            'user_id' => null,
            'name' => 'Nadia Kamran',
            'email' => 'nadia@example.com',
            'phone' => '03001234567',
            'designation' => 'General Manager',
            'salary' => 90000,
            'joining_date' => '2026-01-01',
            'status' => 'inactive',
        ]);

        $response->assertRedirect(route('staff.show', $staff));

        $staff->refresh();

        $this->assertSame('General Manager', $staff->designation);
        $this->assertSame('inactive', $staff->status);
        $this->assertNull($staff->user_id);
    }

    public function test_staff_can_be_deleted_and_releases_linked_user(): void
    {
        $admin = $this->admin();
        $user = $this->makeUser();
        $staff = $this->makeStaff(['user_id' => $user->id]);

        $this->actingAs($admin)
            ->delete(route('staff.destroy', $staff))
            ->assertRedirect(route('staff.index'));

        $this->assertSoftDeleted('staff', ['id' => $staff->id]);
        $this->assertDatabaseHas('staff', [
            'id' => $staff->id,
            'user_id' => null,
        ]);
    }

    public function test_staff_pages_render(): void
    {
        $admin = $this->admin();
        $staff = $this->makeStaff();

        $this->actingAs($admin)->get(route('staff.create'))->assertOk()->assertSee('Add Staff');
        $this->actingAs($admin)->get(route('staff.show', $staff))->assertOk()->assertSee('Staff details');
        $this->actingAs($admin)->get(route('staff.edit', $staff))->assertOk()->assertSee('Edit Staff');
    }

    public function test_staff_requires_permission(): void
    {
        $user = $this->makeUser('no-staff@example.com');

        $this->actingAs($user)->get(route('staff.index'))->assertForbidden();
    }
}
