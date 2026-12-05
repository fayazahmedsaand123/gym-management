<?php

namespace Tests\Feature;

use App\Models\Member;
use App\Models\MemberTrainingPackage;
use App\Models\Role;
use App\Models\Trainer;
use App\Models\TrainingPackage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TrainerManagementTest extends TestCase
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

    private function makeTrainer(array $attributes = []): Trainer
    {
        return Trainer::create(array_merge([
            'trainer_code' => 'TRN-00001',
            'full_name' => 'Hamza Ali',
            'phone' => '03001234567',
            'specialization' => 'Strength training',
            'joining_date' => '2026-01-01',
            'status' => 'active',
        ], $attributes));
    }

    private function makePackage(Trainer $trainer, array $attributes = []): TrainingPackage
    {
        return TrainingPackage::create(array_merge([
            'name' => '12 Session Pack',
            'trainer_id' => $trainer->id,
            'duration_days' => 30,
            'sessions_count' => 12,
            'price' => 10000,
            'is_active' => true,
        ], $attributes));
    }

    private function makeMember(): Member
    {
        return Member::create([
            'member_code' => 'GYM-00001',
            'full_name' => 'Ali Raza',
            'phone' => '03009998888',
            'joining_date' => '2026-01-01',
            'status' => 'active',
        ]);
    }

    public function test_trainers_index_lists_trainers(): void
    {
        $this->actingAs($this->admin());
        $this->makeTrainer();

        $response = $this->get(route('trainers.index'));

        $response->assertOk();
        $response->assertSee('Hamza Ali');
        $response->assertSee('TRN-00001');
    }

    public function test_trainer_can_be_created(): void
    {
        $admin = $this->admin();

        $response = $this->actingAs($admin)->post(route('trainers.store'), [
            'full_name' => 'Sana Malik',
            'phone' => '03111222333',
            'email' => 'sana@example.com',
            'specialization' => 'Yoga',
            'experience_years' => 5,
            'salary' => 80000,
            'joining_date' => '2026-02-01',
            'status' => 'active',
        ]);

        $trainer = Trainer::where('phone', '03111222333')->firstOrFail();

        $response->assertRedirect(route('trainers.show', $trainer));
        $this->assertSame('TRN-00001', $trainer->trainer_code);
        $this->assertSame('Yoga', $trainer->specialization);
    }

    public function test_trainer_can_be_updated(): void
    {
        $admin = $this->admin();
        $trainer = $this->makeTrainer();

        $response = $this->actingAs($admin)->put(route('trainers.update', $trainer), [
            'full_name' => 'Hamza Ali Khan',
            'phone' => '03007654321',
            'joining_date' => '2026-01-01',
            'status' => 'inactive',
        ]);

        $response->assertRedirect(route('trainers.show', $trainer));
        $this->assertSame('Hamza Ali Khan', $trainer->fresh()->full_name);
        $this->assertSame('inactive', $trainer->fresh()->status);
    }

    public function test_trainer_can_be_deleted(): void
    {
        $admin = $this->admin();
        $trainer = $this->makeTrainer();

        $this->actingAs($admin)->delete(route('trainers.destroy', $trainer))
            ->assertRedirect(route('trainers.index'));

        $this->assertSoftDeleted($trainer);
    }

    public function test_training_package_can_be_created(): void
    {
        $admin = $this->admin();
        $trainer = $this->makeTrainer();

        $response = $this->actingAs($admin)->post(route('training-packages.store'), [
            'name' => 'Strength Starter',
            'trainer_id' => $trainer->id,
            'duration_days' => 45,
            'sessions_count' => 16,
            'price' => 15000,
            'description' => 'Beginner strength program',
            'is_active' => 1,
        ]);

        $package = TrainingPackage::where('name', 'Strength Starter')->firstOrFail();

        $response->assertRedirect(route('training-packages.show', $package));
        $this->assertSame($trainer->id, $package->trainer_id);
        $this->assertTrue($package->is_active);
    }

    public function test_training_package_with_assignments_cannot_be_deleted(): void
    {
        $admin = $this->admin();
        $trainer = $this->makeTrainer();
        $package = $this->makePackage($trainer);
        $member = $this->makeMember();

        MemberTrainingPackage::create([
            'member_id' => $member->id,
            'training_package_id' => $package->id,
            'trainer_id' => $trainer->id,
            'start_date' => '2026-01-01',
            'end_date' => '2026-01-30',
            'total_sessions' => 12,
            'used_sessions' => 0,
            'price' => 10000,
            'status' => 'active',
        ]);

        $response = $this->actingAs($admin)
            ->from(route('training-packages.index'))
            ->delete(route('training-packages.destroy', $package));

        $response->assertRedirect(route('training-packages.index'));
        $response->assertSessionHasErrors('package');
        $this->assertNotSoftDeleted($package);
    }

    public function test_training_package_can_be_assigned_to_member_with_payment(): void
    {
        $admin = $this->admin();
        $trainer = $this->makeTrainer();
        $package = $this->makePackage($trainer);
        $member = $this->makeMember();

        $response = $this->actingAs($admin)->post(route('member-packages.store', $member), [
            'training_package_id' => $package->id,
            'trainer_id' => $trainer->id,
            'start_date' => '2026-01-01',
            'total_sessions' => 10,
            'discount' => 1000,
            'payment_method' => 'cash',
            'payment_status' => 'paid',
        ]);

        $response->assertRedirect(route('members.show', $member));

        $assignment = $member->trainingPackages()->firstOrFail();
        $this->assertSame('2026-01-30', $assignment->end_date->toDateString());
        $this->assertSame(10, $assignment->total_sessions);
        $this->assertSame(0, $assignment->used_sessions);
        $this->assertSame('active', $assignment->status);

        $payment = $member->payments()->firstOrFail();
        $this->assertSame('training_package', $payment->payment_type);
        $this->assertEquals(9000, (float) $payment->total);
        $this->assertSame('paid', $payment->status);
    }

    public function test_session_can_be_recorded_and_completes_package(): void
    {
        $admin = $this->admin();
        $trainer = $this->makeTrainer();
        $package = $this->makePackage($trainer, ['sessions_count' => 2]);
        $member = $this->makeMember();

        $assignment = MemberTrainingPackage::create([
            'member_id' => $member->id,
            'training_package_id' => $package->id,
            'trainer_id' => $trainer->id,
            'start_date' => '2026-01-01',
            'end_date' => '2026-01-30',
            'total_sessions' => 2,
            'used_sessions' => 0,
            'price' => 10000,
            'status' => 'active',
        ]);

        $this->actingAs($admin)
            ->patch(route('member-packages.session', $assignment))
            ->assertRedirect(route('members.show', $member));

        $this->assertSame(1, $assignment->fresh()->used_sessions);
        $this->assertSame('active', $assignment->fresh()->status);

        $this->actingAs($admin)
            ->patch(route('member-packages.session', $assignment))
            ->assertRedirect(route('members.show', $member));

        $this->assertSame(2, $assignment->fresh()->used_sessions);
        $this->assertSame('completed', $assignment->fresh()->status);
    }

    public function test_assigned_training_package_can_be_cancelled(): void
    {
        $admin = $this->admin();
        $trainer = $this->makeTrainer();
        $package = $this->makePackage($trainer);
        $member = $this->makeMember();

        $assignment = MemberTrainingPackage::create([
            'member_id' => $member->id,
            'training_package_id' => $package->id,
            'trainer_id' => $trainer->id,
            'start_date' => '2026-01-01',
            'end_date' => '2026-01-30',
            'total_sessions' => 12,
            'used_sessions' => 0,
            'price' => 10000,
            'status' => 'active',
        ]);

        $this->actingAs($admin)
            ->patch(route('member-packages.cancel', $assignment))
            ->assertRedirect(route('members.show', $member));

        $this->assertSame('cancelled', $assignment->fresh()->status);
    }
}
