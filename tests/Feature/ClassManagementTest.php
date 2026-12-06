<?php

namespace Tests\Feature;

use App\Models\ClassBooking;
use App\Models\ClassSchedule;
use App\Models\GymClass;
use App\Models\Member;
use App\Models\Role;
use App\Models\Trainer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClassManagementTest extends TestCase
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

    private function makeTrainer(): Trainer
    {
        return Trainer::create([
            'trainer_code' => 'TRN-00001',
            'full_name' => 'Hamza Ali',
            'phone' => '03001234567',
            'specialization' => 'Strength training',
            'joining_date' => '2026-01-01',
            'status' => 'active',
        ]);
    }

    private function makeClass(array $attributes = []): GymClass
    {
        return GymClass::create(array_merge([
            'name' => 'Morning HIIT',
            'capacity' => 20,
            'duration_minutes' => 60,
            'class_type' => 'HIIT',
            'room' => 'Studio A',
            'price' => 1500,
            'is_active' => true,
        ], $attributes));
    }

    private function makeSchedule(GymClass $gymClass, array $attributes = []): ClassSchedule
    {
        return ClassSchedule::create(array_merge([
            'gym_class_id' => $gymClass->id,
            'day_of_week' => 1,
            'start_time' => '06:00',
            'end_time' => '07:00',
        ], $attributes));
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

    public function test_classes_index_and_weekly_schedule_render(): void
    {
        $this->actingAs($this->admin());
        $gymClass = $this->makeClass();
        $this->makeSchedule($gymClass);

        $this->get(route('classes.index'))
            ->assertOk()
            ->assertSee('Morning HIIT');

        $this->get(route('classes.schedule'))
            ->assertOk()
            ->assertSee('Morning HIIT')
            ->assertSee('Monday');
    }

    public function test_class_can_be_created_with_sessions(): void
    {
        $admin = $this->admin();
        $trainer = $this->makeTrainer();

        $response = $this->actingAs($admin)->post(route('classes.store'), [
            'name' => 'Evening Yoga',
            'trainer_id' => $trainer->id,
            'capacity' => 15,
            'duration_minutes' => 45,
            'class_type' => 'Yoga',
            'room' => 'Studio B',
            'price' => 1200,
            'description' => 'Relaxing evening flow',
            'is_active' => 1,
        ]);

        $gymClass = GymClass::where('name', 'Evening Yoga')->firstOrFail();

        $response->assertRedirect(route('classes.show', $gymClass));
        $this->assertSame($trainer->id, $gymClass->trainer_id);

        $this->actingAs($admin)->post(route('classes.schedules.store', $gymClass), [
            'day_of_week' => 3,
            'start_time' => '18:00',
            'end_time' => '18:45',
        ])->assertRedirect(route('classes.show', $gymClass));

        $this->assertDatabaseHas('class_schedules', [
            'gym_class_id' => $gymClass->id,
            'day_of_week' => 3,
            'start_time' => '18:00:00',
        ]);
    }

    public function test_class_can_be_updated_and_deleted(): void
    {
        $admin = $this->admin();
        $gymClass = $this->makeClass();

        $this->actingAs($admin)->put(route('classes.update', $gymClass), [
            'name' => 'Morning HIIT Advanced',
            'capacity' => 25,
            'duration_minutes' => 60,
            'class_type' => 'HIIT',
            'room' => 'Studio A',
            'price' => 1800,
            'is_active' => 1,
        ])->assertRedirect(route('classes.show', $gymClass));

        $this->assertSame('Morning HIIT Advanced', $gymClass->fresh()->name);
        $this->assertSame(25, $gymClass->fresh()->capacity);

        $this->actingAs($admin)->delete(route('classes.destroy', $gymClass))
            ->assertRedirect(route('classes.index'));

        $this->assertSoftDeleted($gymClass);
    }

    public function test_class_with_bookings_cannot_be_deleted(): void
    {
        $admin = $this->admin();
        $gymClass = $this->makeClass();
        $schedule = $this->makeSchedule($gymClass);
        $member = $this->makeMember();

        ClassBooking::create([
            'class_schedule_id' => $schedule->id,
            'member_id' => $member->id,
            'status' => 'booked',
            'booked_at' => now(),
        ]);

        $response = $this->actingAs($admin)
            ->from(route('classes.show', $gymClass))
            ->delete(route('classes.destroy', $gymClass));

        $response->assertRedirect(route('classes.show', $gymClass));
        $response->assertSessionHasErrors('class');
        $this->assertNotSoftDeleted($gymClass);
    }

    public function test_schedule_with_bookings_cannot_be_removed(): void
    {
        $admin = $this->admin();
        $gymClass = $this->makeClass();
        $schedule = $this->makeSchedule($gymClass);
        $member = $this->makeMember();

        ClassBooking::create([
            'class_schedule_id' => $schedule->id,
            'member_id' => $member->id,
            'status' => 'booked',
            'booked_at' => now(),
        ]);

        $response = $this->actingAs($admin)
            ->from(route('classes.show', $gymClass))
            ->delete(route('classes.schedules.destroy', [$gymClass, $schedule]));

        $response->assertRedirect(route('classes.show', $gymClass));
        $response->assertSessionHasErrors('schedule');
        $this->assertDatabaseHas('class_schedules', ['id' => $schedule->id]);
    }

    public function test_booking_is_waitlisted_when_class_is_full(): void
    {
        $admin = $this->admin();
        $gymClass = $this->makeClass(['capacity' => 1]);
        $schedule = $this->makeSchedule($gymClass);
        $first = $this->makeMember();
        $second = $this->makeMember([
            'member_code' => 'GYM-00002',
            'full_name' => 'Sara Khan',
            'phone' => '03111222333',
        ]);

        $this->actingAs($admin)->post(route('bookings.store'), [
            'member_id' => $first->id,
            'class_schedule_id' => $schedule->id,
        ])->assertRedirect(route('bookings.index'));

        $this->actingAs($admin)->post(route('bookings.store'), [
            'member_id' => $second->id,
            'class_schedule_id' => $schedule->id,
        ])->assertRedirect(route('bookings.index'));

        $this->assertSame('booked', ClassBooking::where('member_id', $first->id)->firstOrFail()->status);
        $this->assertSame('waitlisted', ClassBooking::where('member_id', $second->id)->firstOrFail()->status);
    }

    public function test_cancelling_booking_promotes_waitlisted_member(): void
    {
        $admin = $this->admin();
        $gymClass = $this->makeClass(['capacity' => 1]);
        $schedule = $this->makeSchedule($gymClass);
        $first = $this->makeMember();
        $second = $this->makeMember([
            'member_code' => 'GYM-00002',
            'full_name' => 'Sara Khan',
            'phone' => '03111222333',
        ]);

        $firstBooking = ClassBooking::create([
            'class_schedule_id' => $schedule->id,
            'member_id' => $first->id,
            'status' => 'booked',
            'booked_at' => now(),
        ]);

        $secondBooking = ClassBooking::create([
            'class_schedule_id' => $schedule->id,
            'member_id' => $second->id,
            'status' => 'waitlisted',
            'booked_at' => now()->addMinute(),
        ]);

        $this->actingAs($admin)->patch(route('bookings.status', $firstBooking), [
            'status' => 'cancelled',
        ])->assertRedirect();

        $this->assertSame('cancelled', $firstBooking->fresh()->status);
        $this->assertSame('booked', $secondBooking->fresh()->status);
    }

    public function test_booking_can_be_marked_attended_and_deleted(): void
    {
        $admin = $this->admin();
        $gymClass = $this->makeClass();
        $schedule = $this->makeSchedule($gymClass);
        $member = $this->makeMember();

        $booking = ClassBooking::create([
            'class_schedule_id' => $schedule->id,
            'member_id' => $member->id,
            'status' => 'booked',
            'booked_at' => now(),
        ]);

        $this->actingAs($admin)->patch(route('bookings.status', $booking), [
            'status' => 'attended',
        ])->assertRedirect();

        $booking->refresh();
        $this->assertSame('attended', $booking->status);
        $this->assertNotNull($booking->attended_at);

        $this->actingAs($admin)->delete(route('bookings.destroy', $booking))
            ->assertRedirect(route('bookings.index'));

        $this->assertDatabaseMissing('class_bookings', ['id' => $booking->id]);
    }

    public function test_booking_pages_and_class_show_render(): void
    {
        $this->actingAs($this->admin());
        $gymClass = $this->makeClass();
        $this->makeSchedule($gymClass);
        $this->makeMember();

        $this->get(route('classes.show', $gymClass))
            ->assertOk()
            ->assertSee('Weekly sessions')
            ->assertSee('Morning HIIT');

        $this->get(route('bookings.index'))
            ->assertOk()
            ->assertSee('Class Bookings');

        $this->get(route('bookings.create'))
            ->assertOk()
            ->assertSee('New Class Booking');
    }
}
