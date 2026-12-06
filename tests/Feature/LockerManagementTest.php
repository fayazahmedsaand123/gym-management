<?php

namespace Tests\Feature;

use App\Models\Locker;
use App\Models\LockerAssignment;
use App\Models\Member;
use App\Models\Payment;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LockerManagementTest extends TestCase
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

    private function makeLocker(array $attributes = []): Locker
    {
        return Locker::create(array_merge([
            'locker_number' => 'L-01',
            'location' => 'Changing room A',
            'price' => 2000,
            'status' => 'available',
        ], $attributes));
    }

    private function assignPayload(Locker $locker, Member $member, array $attributes = []): array
    {
        return array_merge([
            'locker_id' => $locker->id,
            'member_id' => $member->id,
            'start_date' => '2026-02-01',
            'end_date' => '2026-03-01',
            'price' => 2000,
            'payment_method' => 'cash',
            'payment_status' => 'paid',
        ], $attributes);
    }

    public function test_lockers_index_lists_and_filters_lockers(): void
    {
        $admin = $this->admin();
        $member = $this->makeMember();

        $available = $this->makeLocker();
        $occupied = $this->makeLocker([
            'locker_number' => 'L-02',
            'location' => 'Changing room B',
            'status' => 'occupied',
        ]);

        LockerAssignment::create([
            'locker_id' => $occupied->id,
            'member_id' => $member->id,
            'start_date' => '2026-02-01',
            'end_date' => '2026-03-01',
            'price' => 2000,
            'status' => 'active',
        ]);

        $this->actingAs($admin)->get(route('lockers.index'))
            ->assertOk()
            ->assertSee('L-01')
            ->assertSee('L-02')
            ->assertSee('Ali Raza')
            ->assertSee($available->location);

        $this->get(route('lockers.index', ['status' => 'available']))
            ->assertOk()
            ->assertSee('L-01')
            ->assertDontSee('L-02');

        $this->get(route('lockers.index', ['search' => 'Ali Raza']))
            ->assertOk()
            ->assertSee('L-02')
            ->assertDontSee('L-01');
    }

    public function test_locker_can_be_created_updated_and_deleted(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('lockers.store'), [
            'locker_number' => 'L-10',
            'location' => 'VIP room',
            'price' => 3500,
            'status' => 'available',
            'notes' => 'Premium locker',
        ])->assertRedirect();

        $locker = Locker::where('locker_number', 'L-10')->firstOrFail();
        $this->assertSame('3500.00', $locker->price);

        $this->actingAs($admin)->put(route('lockers.update', $locker), [
            'locker_number' => 'L-10A',
            'location' => 'VIP room',
            'price' => 4000,
            'status' => 'maintenance',
        ])->assertRedirect(route('lockers.show', $locker));

        $locker->refresh();
        $this->assertSame('L-10A', $locker->locker_number);
        $this->assertSame('4000.00', $locker->price);
        $this->assertSame('maintenance', $locker->status);

        $this->actingAs($admin)->delete(route('lockers.destroy', $locker))
            ->assertRedirect(route('lockers.index'));

        $this->assertSoftDeleted($locker);
    }

    public function test_locker_can_be_assigned_to_member_and_creates_payment(): void
    {
        $admin = $this->admin();
        $member = $this->makeMember();
        $locker = $this->makeLocker();

        $response = $this->actingAs($admin)->post(route('lockers.assign'), $this->assignPayload($locker, $member));

        $assignment = LockerAssignment::firstOrFail();

        $response->assertRedirect(route('lockers.show', $locker));
        $this->assertSame($locker->id, $assignment->locker_id);
        $this->assertSame($member->id, $assignment->member_id);
        $this->assertSame('active', $assignment->status);
        $this->assertSame('occupied', $locker->fresh()->status);

        $payment = Payment::firstOrFail();
        $this->assertSame('PAY-00001', $payment->payment_code);
        $this->assertSame('locker', $payment->payment_type);
        $this->assertSame('2000.00', $payment->total);
        $this->assertSame(LockerAssignment::class, $payment->payable_type);
        $this->assertSame($assignment->id, $payment->payable_id);
    }

    public function test_occupied_locker_cannot_be_assigned_to_another_member(): void
    {
        $admin = $this->admin();
        $member = $this->makeMember();
        $otherMember = $this->makeMember([
            'member_code' => 'GYM-00002',
            'full_name' => 'Sara Khan',
            'phone' => '03112223333',
        ]);
        $locker = $this->makeLocker();

        $this->actingAs($admin)->post(route('lockers.assign'), $this->assignPayload($locker, $member));

        $response = $this->actingAs($admin)
            ->from(route('lockers.show', $locker))
            ->post(route('lockers.assign'), $this->assignPayload($locker, $otherMember));

        $response->assertRedirect(route('lockers.show', $locker));
        $response->assertSessionHasErrors('locker_id');
        $this->assertSame(1, LockerAssignment::count());
    }

    public function test_member_cannot_have_two_active_locker_assignments(): void
    {
        $admin = $this->admin();
        $member = $this->makeMember();
        $firstLocker = $this->makeLocker();
        $secondLocker = $this->makeLocker(['locker_number' => 'L-02']);

        $this->actingAs($admin)->post(route('lockers.assign'), $this->assignPayload($firstLocker, $member));

        $response = $this->actingAs($admin)
            ->from(route('lockers.show', $secondLocker))
            ->post(route('lockers.assign'), $this->assignPayload($secondLocker, $member));

        $response->assertRedirect(route('lockers.show', $secondLocker));
        $response->assertSessionHasErrors('member_id');
        $this->assertSame('available', $secondLocker->fresh()->status);
        $this->assertSame(1, LockerAssignment::count());
    }

    public function test_locker_assignment_can_be_released(): void
    {
        $admin = $this->admin();
        $member = $this->makeMember();
        $locker = $this->makeLocker();

        $this->actingAs($admin)->post(route('lockers.assign'), $this->assignPayload($locker, $member));

        $assignment = LockerAssignment::firstOrFail();

        $this->actingAs($admin)
            ->from(route('lockers.show', $locker))
            ->patch(route('locker-assignments.release', $assignment))
            ->assertRedirect(route('lockers.show', $locker));

        $this->assertSame('released', $assignment->fresh()->status);
        $this->assertSame('available', $locker->fresh()->status);
    }

    public function test_locker_with_assignment_history_cannot_be_deleted(): void
    {
        $admin = $this->admin();
        $member = $this->makeMember();
        $locker = $this->makeLocker();

        $this->actingAs($admin)->post(route('lockers.assign'), $this->assignPayload($locker, $member));

        $response = $this->actingAs($admin)
            ->from(route('lockers.show', $locker))
            ->delete(route('lockers.destroy', $locker));

        $response->assertRedirect(route('lockers.show', $locker));
        $response->assertSessionHasErrors('locker');
        $this->assertNotSoftDeleted($locker);
    }

    public function test_locker_pages_render(): void
    {
        $this->actingAs($this->admin());
        $locker = $this->makeLocker();

        $this->get(route('lockers.index'))->assertOk()->assertSee('Lockers');
        $this->get(route('lockers.create'))->assertOk()->assertSee('Add Locker');
        $this->get(route('lockers.show', $locker))->assertOk()->assertSee('Assign to member');
        $this->get(route('lockers.edit', $locker))->assertOk()->assertSee('Edit Locker');
    }
}
