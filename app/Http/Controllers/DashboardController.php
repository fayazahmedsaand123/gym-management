<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\ClassSchedule;
use App\Models\Expense;
use App\Models\Member;
use App\Models\MemberMembership;
use App\Models\Payment;
use App\Models\Trainer;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $from = $request->filled('from')
            ? Carbon::parse($request->input('from'))->startOfDay()
            : now()->subMonths(11)->startOfMonth();
        $to = $request->filled('to')
            ? Carbon::parse($request->input('to'))->endOfDay()
            : now()->endOfMonth();

        $months = $this->monthBuckets($from, $to);

        $monthlyRevenue = Payment::where('status', 'paid')
            ->whereBetween('payment_date', [now()->startOfMonth(), now()->endOfMonth()])
            ->sum('total');
        $previousMonthRevenue = Payment::where('status', 'paid')
            ->whereBetween('payment_date', [now()->subMonthNoOverflow()->startOfMonth(), now()->subMonthNoOverflow()->endOfMonth()])
            ->sum('total');

        $newMembersThisMonth = Member::whereBetween('joining_date', [now()->startOfMonth(), now()->endOfMonth()])->count();
        $newMembersLastMonth = Member::whereBetween('joining_date', [now()->subMonthNoOverflow()->startOfMonth(), now()->subMonthNoOverflow()->endOfMonth()])->count();

        $expensesThisMonth = Expense::whereBetween('expense_date', [now()->startOfMonth(), now()->endOfMonth()])->sum('amount');
        $expensesLastMonth = Expense::whereBetween('expense_date', [now()->subMonthNoOverflow()->startOfMonth(), now()->subMonthNoOverflow()->endOfMonth()])->sum('amount');

        $pendingPaymentQuery = Payment::whereIn('status', ['pending', 'overdue', 'partial']);

        $stats = [
            'total_members' => Member::count(),
            'active_members' => Member::where('status', 'active')->count(),
            'expired_members' => Member::where('status', 'expired')->count(),
            'new_members_this_month' => $newMembersThisMonth,
            'total_revenue' => Payment::where('status', 'paid')->sum('total'),
            'monthly_revenue' => $monthlyRevenue,
            'pending_payments' => (clone $pendingPaymentQuery)->count(),
            'pending_payments_amount' => (clone $pendingPaymentQuery)->sum('total'),
            'total_trainers' => Trainer::count(),
            'classes_today' => ClassSchedule::where('day_of_week', now()->dayOfWeekIso)->count(),
            'total_expenses' => Expense::sum('amount'),
            'monthly_expenses' => $expensesThisMonth,
        ];

        $trends = [
            'revenue' => $this->percentageChange((float) $monthlyRevenue, (float) $previousMonthRevenue),
            'new_members' => $this->percentageChange((float) $newMembersThisMonth, (float) $newMembersLastMonth),
            'expenses' => $this->percentageChange((float) $expensesThisMonth, (float) $expensesLastMonth),
        ];

        $charts = [
            'revenue' => $this->buildMonthlyChart($months, Payment::where('status', 'paid')
                ->whereBetween('payment_date', [$from, $to])
                ->selectRaw('YEAR(payment_date) as year, MONTH(payment_date) as month, SUM(total) as total')
                ->groupByRaw('YEAR(payment_date), MONTH(payment_date)')
                ->get(), 'total'),
            'members' => $this->buildMonthlyChart($months, Member::whereBetween('joining_date', [$from, $to])
                ->selectRaw('YEAR(joining_date) as year, MONTH(joining_date) as month, COUNT(*) as total')
                ->groupByRaw('YEAR(joining_date), MONTH(joining_date)')
                ->get(), 'total'),
            'attendance' => $this->buildMonthlyChart($months, DB::table('attendance')
                ->whereBetween('attendance_date', [$from->toDateString(), $to->toDateString()])
                ->selectRaw('YEAR(attendance_date) as year, MONTH(attendance_date) as month, COUNT(*) as total')
                ->groupByRaw('YEAR(attendance_date), MONTH(attendance_date)')
                ->get(), 'total'),
            'expenses' => $this->buildMonthlyChart($months, Expense::whereBetween('expense_date', [$from, $to])
                ->selectRaw('YEAR(expense_date) as year, MONTH(expense_date) as month, SUM(amount) as total')
                ->groupByRaw('YEAR(expense_date), MONTH(expense_date)')
                ->get(), 'total'),
            'payments' => $this->paymentStatusChart($from, $to),
            'plans' => $this->planDistributionChart($from, $to),
        ];

        $recentMembers = Member::with('currentMembership.plan')->latest()->take(5)->get();
        $recentPayments = Payment::with('member')->latest()->take(5)->get();
        $todaySchedules = ClassSchedule::with(['gymClass.trainer'])
            ->where('day_of_week', now()->dayOfWeekIso)
            ->orderBy('start_time')
            ->take(6)
            ->get();
        $expiringMemberships = MemberMembership::with(['member', 'plan'])
            ->where('status', 'active')
            ->whereBetween('end_date', [today(), today()->addDays(14)])
            ->orderBy('end_date')
            ->take(5)
            ->get();
        $pendingPaymentsList = Payment::with('member')
            ->whereIn('status', ['pending', 'overdue', 'partial'])
            ->orderBy('due_date')
            ->take(5)
            ->get();
        $recentActivities = ActivityLog::with('user')->latest()->take(8)->get();

        return view('dashboard.index', compact(
            'stats',
            'trends',
            'charts',
            'recentMembers',
            'recentPayments',
            'todaySchedules',
            'expiringMemberships',
            'pendingPaymentsList',
            'recentActivities',
            'from',
            'to'
        ));
    }

    private function monthBuckets(Carbon $from, Carbon $to): array
    {
        $months = [];
        $cursor = $from->copy()->startOfMonth();
        $last = $to->copy()->startOfMonth();
        $limit = 0;

        while ($cursor->lessThanOrEqualTo($last) && $limit < 24) {
            $months[] = $cursor->copy();
            $cursor->addMonth();
            $limit++;
        }

        if (empty($months)) {
            $months[] = now()->startOfMonth();
        }

        return $months;
    }

    private function buildMonthlyChart(array $months, $rows, string $valueKey): array
    {
        $indexed = $rows->keyBy(fn ($row) => $row->year.'-'.str_pad((string) $row->month, 2, '0', STR_PAD_LEFT));

        $labels = [];
        $values = [];

        foreach ($months as $month) {
            $key = $month->format('Y-m');
            $labels[] = $month->format('M Y');
            $values[] = (float) ($indexed[$key]->{$valueKey} ?? 0);
        }

        return ['labels' => $labels, 'values' => $values];
    }

    private function paymentStatusChart(Carbon $from, Carbon $to): array
    {
        $counts = Payment::whereBetween('payment_date', [$from, $to])
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $statuses = ['paid', 'pending', 'overdue', 'partial', 'cancelled'];

        return [
            'labels' => array_map(fn ($status) => ucfirst($status), $statuses),
            'values' => array_map(fn ($status) => (int) ($counts[$status] ?? 0), $statuses),
        ];
    }

    private function planDistributionChart(Carbon $from, Carbon $to): array
    {
        $rows = DB::table('member_memberships')
            ->join('membership_plans', 'membership_plans.id', '=', 'member_memberships.membership_plan_id')
            ->whereNull('member_memberships.deleted_at')
            ->whereBetween('member_memberships.start_date', [$from->toDateString(), $to->toDateString()])
            ->selectRaw('membership_plans.name as plan_name, COUNT(*) as total')
            ->groupBy('membership_plans.name')
            ->orderByDesc('total')
            ->get();

        return [
            'labels' => $rows->pluck('plan_name')->all(),
            'values' => $rows->pluck('total')->map(fn ($value) => (int) $value)->all(),
        ];
    }

    private function percentageChange(float $current, float $previous): ?float
    {
        if ($previous <= 0) {
            return $current > 0 ? 100.0 : null;
        }

        return round((($current - $previous) / $previous) * 100, 1);
    }
}
