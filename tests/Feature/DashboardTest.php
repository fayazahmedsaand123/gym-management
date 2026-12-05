<?php

namespace Tests\Feature;

use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\Member;
use App\Models\MemberMembership;
use App\Models\MembershipPlan;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_uses_real_database_statistics(): void
    {
        $user = User::create([
            'name' => 'Dashboard Admin',
            'email' => 'dashboard@example.com',
            'password' => 'Password123',
            'status' => 'active',
        ]);

        $plan = MembershipPlan::create([
            'name' => 'Monthly',
            'slug' => 'monthly',
            'duration_days' => 30,
            'price' => 5000,
            'is_active' => true,
        ]);

        $activeMember = Member::create([
            'member_code' => 'GYM-00001',
            'full_name' => 'Active Member',
            'phone' => '03001111111',
            'joining_date' => now()->toDateString(),
            'status' => 'active',
        ]);

        Member::create([
            'member_code' => 'GYM-00002',
            'full_name' => 'Expired Member',
            'phone' => '03002222222',
            'joining_date' => now()->toDateString(),
            'status' => 'expired',
        ]);

        MemberMembership::create([
            'member_id' => $activeMember->id,
            'membership_plan_id' => $plan->id,
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDays(5)->toDateString(),
            'price' => 5000,
            'status' => 'active',
        ]);

        Payment::create([
            'payment_code' => 'PAY-00001',
            'member_id' => $activeMember->id,
            'payment_type' => 'membership',
            'amount' => 100,
            'total' => 100,
            'payment_method' => 'cash',
            'payment_date' => now()->toDateString(),
            'status' => 'paid',
        ]);

        Payment::create([
            'payment_code' => 'PAY-00002',
            'member_id' => $activeMember->id,
            'payment_type' => 'membership',
            'amount' => 50,
            'total' => 50,
            'payment_method' => 'cash',
            'payment_date' => now()->toDateString(),
            'due_date' => now()->addDays(7)->toDateString(),
            'status' => 'pending',
        ]);

        $category = ExpenseCategory::create(['name' => 'Utilities', 'is_active' => true]);

        Expense::create([
            'expense_code' => 'EXP-00001',
            'expense_category_id' => $category->id,
            'title' => 'Electricity',
            'amount' => 30,
            'payment_method' => 'cash',
            'expense_date' => now()->toDateString(),
        ]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk();
        $response->assertViewHas('stats', function (array $stats) {
            return $stats['total_members'] === 2
                && $stats['active_members'] === 1
                && $stats['expired_members'] === 1
                && (float) $stats['total_revenue'] === 100.0
                && (float) $stats['total_expenses'] === 30.0
                && $stats['pending_payments'] === 1;
        });

        $response->assertViewHas('charts', function (array $charts) {
            return isset($charts['revenue'], $charts['members'], $charts['attendance'], $charts['payments'], $charts['plans'], $charts['expenses']);
        });

        $response->assertViewHas('expiringMemberships', function ($memberships) {
            return $memberships->count() === 1;
        });
    }

    public function test_dashboard_rejects_an_invalid_date_range(): void
    {
        $user = User::create([
            'name' => 'Dashboard Admin',
            'email' => 'dashboard2@example.com',
            'password' => 'Password123',
            'status' => 'active',
        ]);

        $response = $this->actingAs($user)
            ->from(route('dashboard'))
            ->get(route('dashboard', [
                'from' => '2026-12-31',
                'to' => '2026-01-01',
            ]));

        $response->assertSessionHasErrors('to');
    }
}
