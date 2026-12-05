<?php

namespace Tests\Feature;

use App\Models\BodyMeasurement;
use App\Models\ClassBooking;
use App\Models\ClassSchedule;
use App\Models\GymClass;
use App\Models\Member;
use App\Models\MemberMembership;
use App\Models\MembershipPlan;
use App\Models\MemberTrainingPackage;
use App\Models\Payment;
use App\Models\Role;
use App\Models\Trainer;
use App\Models\TrainingPackage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DatabaseSchemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_required_tables_exist(): void
    {
        $tables = [
            'users', 'roles', 'permissions', 'permission_role',
            'members', 'membership_plans', 'member_memberships',
            'trainers', 'training_packages', 'member_training_packages',
            'gym_classes', 'class_schedules', 'class_bookings',
            'attendance', 'payments', 'expenses', 'expense_categories',
            'equipment', 'equipment_maintenance', 'lockers', 'locker_assignments',
            'diet_plans', 'diet_meals', 'body_measurements', 'staff',
            'business_settings', 'activity_logs',
        ];

        foreach ($tables as $table) {
            $this->assertTrue(Schema::hasTable($table), "Missing table: {$table}");
        }
    }

    public function test_member_membership_payment_and_booking_relationships(): void
    {
        $role = Role::create([
            'name' => 'Admin',
            'slug' => 'admin',
            'is_system' => true,
        ]);

        $user = User::create([
            'role_id' => $role->id,
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => 'password',
            'status' => 'active',
        ]);

        $member = Member::create([
            'member_code' => 'GYM-00001',
            'full_name' => 'John Doe',
            'phone' => '03001234567',
            'joining_date' => now()->toDateString(),
            'status' => 'active',
        ]);

        $plan = MembershipPlan::create([
            'name' => 'Monthly',
            'slug' => 'monthly',
            'duration_days' => 30,
            'price' => 5000,
            'features' => ['Gym access'],
            'is_active' => true,
        ]);

        $membership = MemberMembership::create([
            'member_id' => $member->id,
            'membership_plan_id' => $plan->id,
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDays(30)->toDateString(),
            'price' => 5000,
            'status' => 'active',
        ]);

        $payment = Payment::create([
            'payment_code' => 'PAY-00001',
            'member_id' => $member->id,
            'payable_type' => MemberMembership::class,
            'payable_id' => $membership->id,
            'payment_type' => 'membership',
            'amount' => 5000,
            'total' => 5000,
            'payment_method' => 'cash',
            'payment_date' => now()->toDateString(),
            'status' => 'paid',
            'received_by' => $user->id,
        ]);

        $trainer = Trainer::create([
            'trainer_code' => 'TRN-00001',
            'full_name' => 'Jane Coach',
            'phone' => '03009876543',
            'joining_date' => now()->toDateString(),
            'status' => 'active',
        ]);

        $package = TrainingPackage::create([
            'name' => 'Personal Training 10',
            'trainer_id' => $trainer->id,
            'duration_days' => 60,
            'sessions_count' => 10,
            'price' => 20000,
            'is_active' => true,
        ]);

        $assignment = MemberTrainingPackage::create([
            'member_id' => $member->id,
            'training_package_id' => $package->id,
            'trainer_id' => $trainer->id,
            'start_date' => now()->toDateString(),
            'total_sessions' => 10,
            'used_sessions' => 4,
            'price' => 20000,
            'status' => 'active',
        ]);

        $class = GymClass::create([
            'name' => 'Morning Yoga',
            'trainer_id' => $trainer->id,
            'capacity' => 20,
            'duration_minutes' => 60,
            'class_type' => 'yoga',
            'price' => 0,
            'is_active' => true,
        ]);

        $schedule = ClassSchedule::create([
            'gym_class_id' => $class->id,
            'day_of_week' => 1,
            'start_time' => '09:00:00',
            'end_time' => '10:00:00',
        ]);

        $booking = ClassBooking::create([
            'class_schedule_id' => $schedule->id,
            'member_id' => $member->id,
            'status' => 'booked',
            'booked_at' => now(),
        ]);

        $measurement = BodyMeasurement::create([
            'member_id' => $member->id,
            'measurement_date' => now()->toDateString(),
            'weight_kg' => 80,
            'height_cm' => 200,
            'recorded_by' => $user->id,
        ]);

        $this->assertSame($membership->id, $member->currentMembership->id);
        $this->assertSame($plan->id, $membership->plan->id);
        $this->assertSame($member->id, $membership->member->id);
        $this->assertSame($membership->id, $payment->payable->id);
        $this->assertSame($user->id, $payment->receiver->id);
        $this->assertCount(1, $member->payments);
        $this->assertSame(6, $assignment->remainingSessions());
        $this->assertSame($class->id, $schedule->gymClass->id);
        $this->assertSame($booking->id, $schedule->bookings->first()->id);
        $this->assertSame($booking->id, $class->bookings->first()->id);
        $this->assertSame('20.00', $measurement->bmi);
        $this->assertCount(1, $trainer->memberPackages);
    }
}
