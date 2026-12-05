<?php

namespace Tests\Feature;

use App\Models\Member;
use App\Models\MemberMembership;
use App\Models\MembershipPlan;
use App\Models\Role;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MemberManagementTest extends TestCase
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

    private function makePlan(array $attributes = []): MembershipPlan
    {
        return MembershipPlan::create(array_merge([
            'name' => 'Monthly',
            'slug' => 'monthly',
            'duration_days' => 30,
            'price' => 5000,
            'features' => ['Gym access', 'Locker'],
            'is_active' => true,
        ], $attributes));
    }

    private function makeMember(array $attributes = []): Member
    {
        return Member::create(array_merge([
            'member_code' => 'GYM-00001',
            'full_name' => 'Ali Raza',
            'phone' => '03001234567',
            'joining_date' => '2026-01-01',
            'status' => 'active',
        ], $attributes));
    }

    public function test_members_index_lists_members(): void
    {
        $this->actingAs($this->admin());
        $this->makeMember();

        $response = $this->get(route('members.index'));

        $response->assertOk();
        $response->assertSee('Ali Raza');
        $response->assertSee('GYM-00001');
    }

    public function test_member_without_permission_cannot_view_members(): void
    {
        $user = User::create([
            'name' => 'No Access',
            'email' => 'noaccess@example.com',
            'password' => 'Password123',
            'status' => 'active',
        ]);

        $this->actingAs($user)->get(route('members.index'))->assertForbidden();
    }

    public function test_create_form_renders(): void
    {
        $this->makePlan();

        $this->actingAs($this->admin())->get(route('members.create'))->assertOk();
    }

    public function test_member_can_be_created_with_initial_membership_and_payment(): void
    {
        $admin = $this->admin();
        $plan = $this->makePlan();

        $response = $this->actingAs($admin)->post(route('members.store'), [
            'full_name' => 'Sara Khan',
            'phone' => '03111222333',
            'email' => 'sara@example.com',
            'gender' => 'female',
            'joining_date' => '2026-01-01',
            'status' => 'active',
            'membership_plan_id' => $plan->id,
            'membership_start_date' => '2026-01-01',
            'discount' => 500,
            'payment_method' => 'cash',
            'payment_status' => 'paid',
        ]);

        $member = Member::where('phone', '03111222333')->firstOrFail();

        $response->assertRedirect(route('members.show', $member));
        $this->assertSame('GYM-00001', $member->member_code);

        $membership = $member->memberships()->firstOrFail();
        $this->assertSame('2026-01-30', $membership->end_date->toDateString());
        $this->assertSame('active', $membership->status);

        $payment = $member->payments()->firstOrFail();
        $this->assertSame('membership', $payment->payment_type);
        $this->assertSame('paid', $payment->status);
        $this->assertEquals(4500, (float) $payment->total);
        $this->assertSame('active', $member->fresh()->status);
    }

    public function test_member_can_be_renewed(): void
    {
        $admin = $this->admin();
        $plan = $this->makePlan();
        $member = $this->makeMember();

        MemberMembership::create([
            'member_id' => $member->id,
            'membership_plan_id' => $plan->id,
            'start_date' => '2026-01-01',
            'end_date' => '2026-01-31',
            'price' => 5000,
            'status' => 'active',
        ]);

        $response = $this->actingAs($admin)->post(route('members.renew.store', $member), [
            'membership_plan_id' => $plan->id,
            'start_date' => '2026-02-01',
            'discount' => 0,
            'payment_method' => 'card',
            'payment_status' => 'paid',
        ]);

        $response->assertRedirect(route('members.show', $member));

        $latest = $member->memberships()->latest('id')->firstOrFail();
        $expectedEnd = Carbon::parse('2026-02-01')->addDays(29)->toDateString();

        $this->assertSame(2, $member->memberships()->count());
        $this->assertSame($expectedEnd, $latest->end_date->toDateString());
        $this->assertSame('card', $member->payments()->latest('id')->first()->payment_method);
    }

    public function test_member_can_be_updated(): void
    {
        $admin = $this->admin();
        $member = $this->makeMember();

        $response = $this->actingAs($admin)->put(route('members.update', $member), [
            'full_name' => 'Ali Raza Updated',
            'phone' => '03009998888',
            'joining_date' => '2026-01-01',
            'status' => 'inactive',
        ]);

        $response->assertRedirect(route('members.show', $member));
        $this->assertSame('Ali Raza Updated', $member->fresh()->full_name);
        $this->assertSame('inactive', $member->fresh()->status);
    }

    public function test_member_can_be_deleted(): void
    {
        $admin = $this->admin();
        $member = $this->makeMember();

        $this->actingAs($admin)->delete(route('members.destroy', $member))
            ->assertRedirect(route('members.index'));

        $this->assertSoftDeleted($member);
    }

    public function test_member_card_renders_barcode_target(): void
    {
        $this->actingAs($this->admin());
        $member = $this->makeMember();

        $response = $this->get(route('members.card', $member));

        $response->assertOk();
        $response->assertSee('member-barcode', false);
        $response->assertSee($member->member_code);
    }

    public function test_membership_plan_can_be_created_with_features(): void
    {
        $admin = $this->admin();

        $response = $this->actingAs($admin)->post(route('membership-plans.store'), [
            'name' => 'Annual Elite',
            'duration_days' => 365,
            'price' => 50000,
            'description' => 'Best value plan',
            'features_text' => "Personal trainer\nSauna access\nPriority booking",
            'is_active' => 1,
        ]);

        $response->assertRedirect(route('membership-plans.index'));

        $plan = MembershipPlan::where('slug', 'annual-elite')->firstOrFail();
        $this->assertSame(['Personal trainer', 'Sauna access', 'Priority booking'], $plan->features);
        $this->assertTrue($plan->is_active);
    }

    public function test_membership_plan_with_memberships_cannot_be_deleted(): void
    {
        $admin = $this->admin();
        $plan = $this->makePlan();
        $member = $this->makeMember();

        MemberMembership::create([
            'member_id' => $member->id,
            'membership_plan_id' => $plan->id,
            'start_date' => '2026-01-01',
            'end_date' => '2026-01-31',
            'price' => 5000,
            'status' => 'active',
        ]);

        $response = $this->actingAs($admin)
            ->from(route('membership-plans.index'))
            ->delete(route('membership-plans.destroy', $plan));

        $response->assertRedirect(route('membership-plans.index'));
        $response->assertSessionHasErrors('plan');
        $this->assertNotSoftDeleted($plan);
    }
}
