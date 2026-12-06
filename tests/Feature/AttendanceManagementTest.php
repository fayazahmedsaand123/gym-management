<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Member;
use App\Models\Role;
use App\Models\Staff;
use App\Models\Trainer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AttendanceManagementTest extends TestCase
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

    private function makeTrainer(): Trainer
    {
        return Trainer::create([
            'trainer_code' => 'TRN-00001',
            'full_name' => 'Hamza Ali',
            'phone' => '03001234567',
            'joining_date' => '2026-01-01',
            'status' => 'active',
        ]);
    }

    private function makeStaff(): Staff
    {
        return Staff::create([
            'staff_code' => 'STF-00001',
            'name' => 'Bilal Ahmed',
            'phone' => '03111222333',
            'designation' => 'Receptionist',
            'joining_date' => '2026-01-01',
            'status' => 'active',
        ]);
    }

    private function makeAttendance(array $attributes = []): Attendance
    {
        return Attendance::create(array_merge([
            'attendee_type' => 'member',
            'attendance_date' => '2026-01-05',
            'check_in' => '2026-01-05 08:30:00',
            'status' => 'present',
            'method' => 'manual',
        ], $attributes));
    }

    public function test_attendance_index_lists_and_filters_records(): void
    {
        $this->actingAs($this->admin());
        $member = $this->makeMember();
        $trainer = $this->makeTrainer();

        $this->makeAttendance(['member_id' => $member->id]);
        $this->makeAttendance([
            'attendee_type' => 'trainer',
            'trainer_id' => $trainer->id,
            'check_in' => '2026-01-05 09:00:00',
        ]);

        $this->get(route('attendance.index', ['date' => '2026-01-05']))
            ->assertOk()
            ->assertSee('Ali Raza')
            ->assertSee('Hamza Ali');

        $this->get(route('attendance.index', ['date' => '2026-01-05', 'type' => 'member']))
            ->assertOk()
            ->assertSee('Ali Raza')
            ->assertDontSee('Hamza Ali');
    }

    public function test_member_attendance_roster_shows_check_in_state(): void
    {
        $this->actingAs($this->admin());
        $member = $this->makeMember();

        $this->get(route('attendance.members', ['date' => '2026-01-05']))
            ->assertOk()
            ->assertSee('Ali Raza')
            ->assertSee('Not checked in');

        $this->makeAttendance(['member_id' => $member->id]);

        $this->get(route('attendance.members', ['date' => '2026-01-05']))
            ->assertOk()
            ->assertSee('Ali Raza')
            ->assertSee('Present');
    }

    public function test_attendance_can_be_recorded_for_a_member(): void
    {
        $admin = $this->admin();
        $member = $this->makeMember();

        $response = $this->actingAs($admin)->post(route('attendance.store'), [
            'attendee_type' => 'member',
            'member_id' => $member->id,
            'attendance_date' => '2026-01-05',
            'check_in_time' => '08:30',
            'check_out_time' => '10:00',
            'status' => 'present',
            'method' => 'manual',
            'notes' => 'Morning workout',
        ]);

        $response->assertRedirect(route('attendance.index', ['date' => '2026-01-05']));

        $attendance = Attendance::firstOrFail();
        $this->assertSame($member->id, $attendance->member_id);
        $this->assertSame('2026-01-05', $attendance->attendance_date->toDateString());
        $this->assertSame('08:30', $attendance->check_in->format('H:i'));
        $this->assertSame('10:00', $attendance->check_out->format('H:i'));
        $this->assertSame('Morning workout', $attendance->notes);
    }

    public function test_duplicate_attendance_for_same_member_and_date_is_rejected(): void
    {
        $admin = $this->admin();
        $member = $this->makeMember();

        $this->makeAttendance(['member_id' => $member->id]);

        $response = $this->actingAs($admin)->post(route('attendance.store'), [
            'attendee_type' => 'member',
            'member_id' => $member->id,
            'attendance_date' => '2026-01-05',
            'check_in_time' => '09:00',
            'status' => 'present',
            'method' => 'manual',
        ]);

        $response->assertSessionHasErrors('attendee_type');
        $this->assertSame(1, Attendance::count());
    }

    public function test_attendee_can_be_checked_out(): void
    {
        $admin = $this->admin();
        $member = $this->makeMember();
        $attendance = $this->makeAttendance(['member_id' => $member->id]);

        $this->actingAs($admin)
            ->from(route('attendance.index', ['date' => '2026-01-05']))
            ->patch(route('attendance.checkout', $attendance))
            ->assertRedirect(route('attendance.index', ['date' => '2026-01-05']));

        $this->assertNotNull($attendance->fresh()->check_out);
    }

    public function test_attendance_can_be_updated_and_deleted(): void
    {
        $admin = $this->admin();
        $member = $this->makeMember();
        $attendance = $this->makeAttendance(['member_id' => $member->id]);

        $this->actingAs($admin)->put(route('attendance.update', $attendance), [
            'attendee_type' => 'member',
            'member_id' => $member->id,
            'attendance_date' => '2026-01-05',
            'check_in_time' => '09:15',
            'check_out_time' => '11:00',
            'status' => 'late',
            'method' => 'barcode',
            'notes' => 'Arrived late',
        ])->assertRedirect(route('attendance.index', ['date' => '2026-01-05']));

        $attendance->refresh();
        $this->assertSame('late', $attendance->status);
        $this->assertSame('barcode', $attendance->method);
        $this->assertSame('09:15', $attendance->check_in->format('H:i'));

        $this->actingAs($admin)->delete(route('attendance.destroy', $attendance))
            ->assertRedirect(route('attendance.index'));

        $this->assertDatabaseMissing('attendance', ['id' => $attendance->id]);
    }

    public function test_trainer_and_staff_attendance_can_be_recorded(): void
    {
        $admin = $this->admin();
        $trainer = $this->makeTrainer();
        $staff = $this->makeStaff();

        $this->actingAs($admin)->post(route('attendance.store'), [
            'attendee_type' => 'trainer',
            'trainer_id' => $trainer->id,
            'attendance_date' => '2026-01-06',
            'check_in_time' => '07:00',
            'status' => 'present',
            'method' => 'manual',
        ])->assertRedirect(route('attendance.index', ['date' => '2026-01-06']));

        $this->actingAs($admin)->post(route('attendance.store'), [
            'attendee_type' => 'staff',
            'staff_id' => $staff->id,
            'attendance_date' => '2026-01-06',
            'check_in_time' => '09:00',
            'status' => 'late',
            'method' => 'qr',
        ])->assertRedirect(route('attendance.index', ['date' => '2026-01-06']));

        $this->assertDatabaseHas('attendance', [
            'attendee_type' => 'trainer',
            'trainer_id' => $trainer->id,
        ]);
        $this->assertDatabaseHas('attendance', [
            'attendee_type' => 'staff',
            'staff_id' => $staff->id,
        ]);
    }

    public function test_attendance_pages_render(): void
    {
        $this->actingAs($this->admin());
        $member = $this->makeMember();
        $attendance = $this->makeAttendance(['member_id' => $member->id]);

        $this->get(route('attendance.index'))->assertOk()->assertSee('Attendance');
        $this->get(route('attendance.members'))->assertOk()->assertSee('Member Attendance');
        $this->get(route('attendance.create'))->assertOk()->assertSee('Record Attendance');
        $this->get(route('attendance.edit', $attendance))->assertOk()->assertSee('Edit Attendance');
    }
}
