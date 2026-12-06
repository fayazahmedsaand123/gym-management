<?php

namespace Tests\Feature;

use App\Models\BusinessSetting;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SettingsTest extends TestCase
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
            'name' => 'Settings Admin',
            'email' => 'settings@example.com',
            'password' => 'Password123',
            'status' => 'active',
            'role_id' => $role->id,
        ]);
    }

    public function test_settings_page_is_visible_to_authorized_users(): void
    {
        $this->actingAs($this->admin())
            ->get(route('settings.index'))
            ->assertOk()
            ->assertSee('Brand identity');
    }

    public function test_settings_can_be_updated(): void
    {
        $response = $this->actingAs($this->admin())->put(route('settings.update'), [
            'gym_name' => 'Iron House Gym',
            'gym_email' => 'hello@ironhouse.test',
            'gym_phone' => '0300 1112223',
            'gym_address' => '12 Main Boulevard, Lahore',
            'gym_about' => 'A premium strength and conditioning gym.',
            'currency_code' => 'PKR',
            'currency_symbol' => 'Rs',
            'tax_percentage' => 5,
            'invoice_prefix' => 'IH',
            'opening_time' => '06:00',
            'closing_time' => '23:00',
            'facebook_url' => 'https://facebook.com/ironhouse',
            'instagram_url' => 'https://instagram.com/ironhouse',
        ]);

        $response->assertRedirect(route('settings.index'));
        $response->assertSessionHas('status');

        $this->assertSame('Iron House Gym', BusinessSetting::get('gym_name'));
        $this->assertSame('PKR', BusinessSetting::get('currency_code'));
        $this->assertSame('Rs', BusinessSetting::get('currency_symbol'));
        $this->assertSame('IH', BusinessSetting::get('invoice_prefix'));
        $this->assertSame('5', (string) BusinessSetting::get('tax_percentage'));
    }

    public function test_settings_require_the_update_permission(): void
    {
        $user = User::create([
            'name' => 'No Access',
            'email' => 'no-settings@example.com',
            'password' => 'Password123',
            'status' => 'active',
        ]);

        $this->actingAs($user)->put(route('settings.update'), [
            'gym_name' => 'Nope Gym',
            'currency_code' => 'USD',
            'currency_symbol' => '$',
            'invoice_prefix' => 'NP',
        ])->assertForbidden();
    }
}
