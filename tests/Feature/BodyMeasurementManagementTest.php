<?php

namespace Tests\Feature;

use App\Models\BodyMeasurement;
use App\Models\Member;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BodyMeasurementManagementTest extends TestCase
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
            'name' => 'Gym Admin',
            'email' => 'admin@example.com',
            'password' => 'Password123',
            'status' => 'active',
            'role_id' => $role->id,
        ]);
    }

    private function makeMember(array $attributes = []): Member
    {
        return Member::create(array_merge([
            'member_code' => 'GYM-00001',
            'full_name' => 'Ali Raza',
            'phone' => '03009998888',
            'joining_date' => '2026-01-01',
            'status' => 'active',
        ], $attributes));
    }

    private function makeMeasurement(Member $member, array $attributes = []): BodyMeasurement
    {
        return BodyMeasurement::create(array_merge([
            'member_id' => $member->id,
            'measurement_date' => '2026-01-05',
            'weight_kg' => 80,
            'height_cm' => 180,
            'chest_cm' => 100,
            'waist_cm' => 85,
            'hips_cm' => 95,
            'arms_cm' => 35,
            'thighs_cm' => 55,
            'body_fat_percentage' => 18,
        ], $attributes));
    }

    public function test_measurements_index_lists_and_filters_records(): void
    {
        $this->actingAs($this->admin());
        $member = $this->makeMember();
        $otherMember = $this->makeMember([
            'member_code' => 'GYM-00002',
            'full_name' => 'Sara Khan',
            'phone' => '03112223333',
        ]);

        $this->makeMeasurement($member);
        $this->makeMeasurement($otherMember, [
            'measurement_date' => '2026-02-05',
            'weight_kg' => 65,
            'height_cm' => 165,
        ]);

        $this->get(route('measurements.index'))
            ->assertOk()
            ->assertSee('Ali Raza')
            ->assertSee('Sara Khan')
            ->assertSee('Normal');

        $this->get(route('measurements.index', ['member_id' => $member->id]))
            ->assertOk()
            ->assertSee('05 Jan 2026')
            ->assertDontSee('05 Feb 2026');

        $this->get(route('measurements.index', ['search' => 'Sara']))
            ->assertOk()
            ->assertSee('05 Feb 2026')
            ->assertDontSee('05 Jan 2026');

        $this->get(route('measurements.index', ['from' => '2026-02-01', 'to' => '2026-02-28']))
            ->assertOk()
            ->assertSee('05 Feb 2026')
            ->assertDontSee('05 Jan 2026');
    }

    public function test_measurement_can_be_recorded_with_calculated_bmi(): void
    {
        $admin = $this->admin();
        $member = $this->makeMember();

        $response = $this->actingAs($admin)->post(route('measurements.store'), [
            'member_id' => $member->id,
            'measurement_date' => '2026-01-10',
            'weight_kg' => 80,
            'height_cm' => 180,
            'chest_cm' => 101,
            'waist_cm' => 84,
            'hips_cm' => 96,
            'arms_cm' => 36,
            'thighs_cm' => 56,
            'body_fat_percentage' => 17.5,
            'notes' => 'Initial assessment',
        ]);

        $measurement = BodyMeasurement::firstOrFail();

        $response->assertRedirect(route('measurements.index', ['member_id' => $member->id]));
        $this->assertSame('24.69', $measurement->bmi);
        $this->assertSame('Normal', $measurement->bmiCategory());
        $this->assertSame($admin->id, $measurement->recorded_by);
        $this->assertSame('17.50', $measurement->body_fat_percentage);
    }

    public function test_duplicate_measurement_for_member_and_date_is_rejected(): void
    {
        $admin = $this->admin();
        $member = $this->makeMember();
        $this->makeMeasurement($member);

        $response = $this->actingAs($admin)
            ->from(route('measurements.create'))
            ->post(route('measurements.store'), [
                'member_id' => $member->id,
                'measurement_date' => '2026-01-05',
                'weight_kg' => 82,
                'height_cm' => 180,
            ]);

        $response->assertRedirect(route('measurements.create'));
        $response->assertSessionHasErrors('member_id');
        $this->assertSame(1, BodyMeasurement::count());
    }

    public function test_measurement_can_be_updated_and_deleted(): void
    {
        $admin = $this->admin();
        $member = $this->makeMember();
        $measurement = $this->makeMeasurement($member);

        $this->actingAs($admin)->put(route('measurements.update', $measurement), [
            'member_id' => $member->id,
            'measurement_date' => '2026-01-05',
            'weight_kg' => 90,
            'height_cm' => 180,
            'waist_cm' => 90,
            'body_fat_percentage' => 20,
        ])->assertRedirect(route('measurements.index', ['member_id' => $member->id]));

        $measurement->refresh();
        $this->assertSame('27.78', $measurement->bmi);
        $this->assertSame('Overweight', $measurement->bmiCategory());

        $this->actingAs($admin)->delete(route('measurements.destroy', $measurement))
            ->assertRedirect(route('measurements.index'));

        $this->assertDatabaseMissing('body_measurements', ['id' => $measurement->id]);
    }

    public function test_measurement_pages_render(): void
    {
        $this->actingAs($this->admin());
        $measurement = $this->makeMeasurement($this->makeMember());

        $this->get(route('measurements.index'))->assertOk()->assertSee('Body Measurements');
        $this->get(route('measurements.create'))->assertOk()->assertSee('Record Measurement');
        $this->get(route('measurements.edit', $measurement))->assertOk()->assertSee('Edit Measurement');
    }
}
