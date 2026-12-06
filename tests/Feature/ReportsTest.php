<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\Member;
use App\Models\MemberMembership;
use App\Models\MembershipPlan;
use App\Models\Payment;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportsTest extends TestCase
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
            'name' => 'Reports Admin',
            'email' => 'reports@example.com',
            'password' => 'Password123',
            'status' => 'active',
            'role_id' => $role->id,
        ]);
    }

    private function seedReportData(): Member
    {
        $plan = MembershipPlan::create([
            'name' => 'Monthly',
            'slug' => 'monthly',
            'duration_days' => 30,
            'price' => 5000,
            'is_active' => true,
        ]);

        $member = Member::create([
            'member_code' => 'GYM-00001',
            'full_name' => 'Report Member',
            'phone' => '03001234567',
            'joining_date' => now()->toDateString(),
            'status' => 'active',
        ]);

        MemberMembership::create([
            'member_id' => $member->id,
            'membership_plan_id' => $plan->id,
            'start_date' => now()->toDateString(),
            'end_date' => now()->addMonth()->toDateString(),
            'price' => 5000,
            'status' => 'active',
        ]);

        Payment::create([
            'payment_code' => 'PAY-RPT-001',
            'member_id' => $member->id,
            'payment_type' => 'membership',
            'amount' => 5000,
            'discount' => 0,
            'tax' => 0,
            'total' => 5000,
            'payment_method' => 'cash',
            'payment_date' => now()->toDateString(),
            'status' => 'paid',
            'paid_at' => now(),
        ]);

        $category = ExpenseCategory::create(['name' => 'Utilities', 'is_active' => true]);

        Expense::create([
            'expense_code' => 'EXP-RPT-001',
            'expense_category_id' => $category->id,
            'title' => 'Electricity',
            'amount' => 12000,
            'payment_method' => 'cash',
            'expense_date' => now()->toDateString(),
        ]);

        Attendance::create([
            'attendee_type' => 'member',
            'member_id' => $member->id,
            'attendance_date' => now()->toDateString(),
            'check_in' => now()->setTime(8, 0),
            'check_out' => now()->setTime(9, 0),
            'status' => 'present',
            'method' => 'qr',
        ]);

        return $member;
    }

    public function test_all_report_pages_are_visible(): void
    {
        $this->actingAs($this->admin());
        $this->seedReportData();

        foreach (['revenue', 'members', 'attendance', 'expenses'] as $report) {
            $this->get(route('reports.'.$report))
                ->assertOk()
                ->assertSee('Report');
        }
    }

    public function test_report_pages_filter_by_date_range(): void
    {
        $this->actingAs($this->admin());
        $this->seedReportData();

        $this->get(route('reports.revenue', [
            'from' => now()->startOfMonth()->toDateString(),
            'to' => now()->endOfMonth()->toDateString(),
        ]))
            ->assertOk()
            ->assertSee('PAY-RPT-001')
            ->assertSee('Report Member');
    }

    public function test_reports_can_be_exported_as_pdf_excel_and_csv(): void
    {
        $this->actingAs($this->admin());
        $this->seedReportData();

        $pdf = $this->get(route('reports.export', ['report' => 'revenue', 'format' => 'pdf']));
        $pdf->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $pdf->headers->get('content-type'));

        $xlsx = $this->get(route('reports.export', ['report' => 'revenue', 'format' => 'xlsx']));
        $xlsx->assertOk();
        $this->assertStringContainsString('spreadsheetml', (string) $xlsx->headers->get('content-type'));

        $csv = $this->get(route('reports.export', ['report' => 'expenses', 'format' => 'csv']));
        $csv->assertOk();
        $this->assertStringContainsString('text/csv', (string) $csv->headers->get('content-type'));
    }

    public function test_reports_require_view_permission(): void
    {
        $user = User::create([
            'name' => 'No Reports',
            'email' => 'no-reports@example.com',
            'password' => 'Password123',
            'status' => 'active',
        ]);

        $this->actingAs($user)->get(route('reports.revenue'))->assertForbidden();
    }

    public function test_reports_reject_invalid_date_ranges(): void
    {
        $this->actingAs($this->admin());

        $this->from(route('reports.revenue'))
            ->get(route('reports.revenue', [
                'from' => '2026-12-31',
                'to' => '2026-01-01',
            ]))
            ->assertSessionHasErrors('to');
    }
}
