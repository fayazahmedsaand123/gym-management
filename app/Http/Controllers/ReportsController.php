<?php

namespace App\Http\Controllers;

use App\Exports\ReportExport;
use App\Models\Attendance;
use App\Models\Expense;
use App\Models\Member;
use App\Models\Payment;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\Response;

class ReportsController extends Controller
{
    public function revenue(Request $request): View
    {
        return $this->render('revenue', $request);
    }

    public function members(Request $request): View
    {
        return $this->render('members', $request);
    }

    public function attendance(Request $request): View
    {
        return $this->render('attendance', $request);
    }

    public function expenses(Request $request): View
    {
        return $this->render('expenses', $request);
    }

    public function export(Request $request, string $report, string $format): Response
    {
        [$from, $to] = $this->range($request);
        $data = $this->reportData($report, $from, $to);
        $period = $from->format('d M Y').' - '.$to->format('d M Y');
        $filename = Str::slug($data['title']).'-'.$from->format('Ymd').'-'.$to->format('Ymd');

        if ($format === 'pdf') {
            return Pdf::loadView('reports.pdf', compact('data', 'from', 'to', 'period'))
                ->setPaper('a4', 'landscape')
                ->download($filename.'.pdf');
        }

        if ($format === 'xlsx') {
            return Excel::download(
                new ReportExport($data['title'], $period, $data['summary'], $data['tables']),
                $filename.'.xlsx'
            );
        }

        return $this->csv($data, $period, $filename);
    }

    private function render(string $report, Request $request): View
    {
        [$from, $to] = $this->range($request);
        $data = $this->reportData($report, $from, $to);

        return view('reports.show', [
            'report' => $data,
            'from' => $from,
            'to' => $to,
            'period' => $from->format('d M Y').' - '.$to->format('d M Y'),
        ]);
    }

    private function range(Request $request): array
    {
        $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $from = $request->filled('from')
            ? Carbon::parse($request->input('from'))->startOfDay()
            : now()->startOfMonth();
        $to = $request->filled('to')
            ? Carbon::parse($request->input('to'))->endOfDay()
            : now()->endOfMonth();

        return [$from, $to];
    }

    private function reportData(string $report, Carbon $from, Carbon $to): array
    {
        return match ($report) {
            'revenue' => $this->revenueData($from, $to),
            'members' => $this->membersData($from, $to),
            'attendance' => $this->attendanceData($from, $to),
            'expenses' => $this->expensesData($from, $to),
        };
    }

    private function revenueData(Carbon $from, Carbon $to): array
    {
        $base = Payment::query()->whereBetween('payment_date', [$from->toDateString(), $to->toDateString()]);
        $paid = (clone $base)->where('status', 'paid');
        $paidCount = (clone $paid)->count();
        $paidTotal = (float) (clone $paid)->sum('total');

        $stats = [
            'collected' => $paidTotal,
            'outstanding' => (float) (clone $base)->whereIn('status', ['pending', 'overdue', 'partial'])->sum('total'),
            'billed' => (float) (clone $base)->sum('amount'),
            'discounts' => (float) (clone $base)->sum('discount'),
            'tax' => (float) (clone $base)->sum('tax'),
            'transactions' => (clone $base)->count(),
            'average' => $paidCount > 0 ? $paidTotal / $paidCount : 0,
        ];

        $months = $this->monthBuckets($from, $to);
        $monthlyRows = (clone $paid)
            ->selectRaw('YEAR(payment_date) as year, MONTH(payment_date) as month, SUM(total) as total')
            ->groupByRaw('YEAR(payment_date), MONTH(payment_date)')
            ->get();

        $byType = (clone $paid)
            ->selectRaw('payment_type, COUNT(*) as transactions, SUM(total) as total')
            ->groupBy('payment_type')
            ->orderByDesc('total')
            ->get();

        $byMethod = (clone $paid)
            ->selectRaw('payment_method, COUNT(*) as transactions, SUM(total) as total')
            ->groupBy('payment_method')
            ->orderByDesc('total')
            ->get();

        $payments = (clone $base)
            ->with('member')
            ->latest('payment_date')
            ->latest('id')
            ->limit(100)
            ->get();

        return [
            'key' => 'revenue',
            'title' => 'Revenue Report',
            'subtitle' => 'Collections, outstanding balances and payment mix for the selected period.',
            'summary' => [
                ['label' => 'Collected', 'value' => $this->money($stats['collected']), 'icon' => 'bi-cash-stack', 'tone' => 'success'],
                ['label' => 'Outstanding', 'value' => $this->money($stats['outstanding']), 'icon' => 'bi-hourglass-split', 'tone' => 'warning'],
                ['label' => 'Billed amount', 'value' => $this->money($stats['billed']), 'icon' => 'bi-receipt', 'tone' => 'primary'],
                ['label' => 'Transactions', 'value' => number_format($stats['transactions']), 'icon' => 'bi-arrow-left-right', 'tone' => 'info'],
                ['label' => 'Average payment', 'value' => $this->money($stats['average']), 'icon' => 'bi-graph-up-arrow', 'tone' => 'purple'],
                ['label' => 'Discounts / tax', 'value' => $this->money($stats['discounts']).' / '.$this->money($stats['tax']), 'icon' => 'bi-percent', 'tone' => 'dark'],
            ],
            'charts' => [
                [
                    'id' => 'reportMainChart',
                    'title' => 'Monthly revenue',
                    'subtitle' => 'Paid revenue across the selected period.',
                    'type' => 'bar',
                    'labels' => $this->monthSeries($months, $monthlyRows, 'total')['labels'],
                    'values' => $this->monthSeries($months, $monthlyRows, 'total')['values'],
                    'money' => true,
                ],
                [
                    'id' => 'reportSecondaryChart',
                    'title' => 'Revenue by type',
                    'subtitle' => 'Collected payments grouped by payment type.',
                    'type' => 'doughnut',
                    'labels' => $byType->map(fn ($row) => Payment::TYPES[$row->payment_type] ?? ucfirst($row->payment_type))->all(),
                    'values' => $byType->map(fn ($row) => (float) $row->total)->all(),
                    'money' => false,
                ],
                [
                    'id' => 'reportTertiaryChart',
                    'title' => 'Revenue by method',
                    'subtitle' => 'Collected payments grouped by payment method.',
                    'type' => 'doughnut',
                    'labels' => $byMethod->map(fn ($row) => Payment::METHODS[$row->payment_method] ?? $row->payment_method)->all(),
                    'values' => $byMethod->map(fn ($row) => (float) $row->total)->all(),
                    'money' => false,
                ],
            ],
            'tables' => [
                [
                    'title' => 'Payment transactions',
                    'headings' => ['Code', 'Member', 'Type', 'Method', 'Date', 'Status', 'Total'],
                    'rows' => $payments->map(fn (Payment $payment) => [
                        $payment->payment_code,
                        $payment->member?->full_name ?? 'Deleted member',
                        Payment::TYPES[$payment->payment_type] ?? ucfirst($payment->payment_type),
                        Payment::METHODS[$payment->payment_method] ?? $payment->payment_method,
                        $payment->payment_date->format('d M Y'),
                        Payment::STATUSES[$payment->status] ?? ucfirst($payment->status),
                        $this->money($payment->total),
                    ])->all(),
                ],
                [
                    'title' => 'Collected by type',
                    'headings' => ['Type', 'Transactions', 'Total'],
                    'rows' => $byType->map(fn ($row) => [
                        Payment::TYPES[$row->payment_type] ?? ucfirst($row->payment_type),
                        number_format($row->transactions),
                        $this->money($row->total),
                    ])->all(),
                ],
                [
                    'title' => 'Collected by method',
                    'headings' => ['Method', 'Transactions', 'Total'],
                    'rows' => $byMethod->map(fn ($row) => [
                        Payment::METHODS[$row->payment_method] ?? $row->payment_method,
                        number_format($row->transactions),
                        $this->money($row->total),
                    ])->all(),
                ],
            ],
        ];
    }

    private function membersData(Carbon $from, Carbon $to): array
    {
        $newMembers = Member::query()->whereBetween('joining_date', [$from->toDateString(), $to->toDateString()]);
        $months = $this->monthBuckets($from, $to);
        $growthRows = (clone $newMembers)
            ->selectRaw('YEAR(joining_date) as year, MONTH(joining_date) as month, COUNT(*) as total')
            ->groupByRaw('YEAR(joining_date), MONTH(joining_date)')
            ->get();

        $plans = DB::table('member_memberships')
            ->join('membership_plans', 'membership_plans.id', '=', 'member_memberships.membership_plan_id')
            ->whereNull('member_memberships.deleted_at')
            ->whereBetween('member_memberships.start_date', [$from->toDateString(), $to->toDateString()])
            ->selectRaw('membership_plans.name as plan_name, COUNT(*) as total')
            ->groupBy('membership_plans.name')
            ->orderByDesc('total')
            ->get();

        $genders = Member::query()
            ->whereBetween('joining_date', [$from->toDateString(), $to->toDateString()])
            ->selectRaw('COALESCE(gender, "other") as gender, COUNT(*) as total')
            ->groupBy('gender')
            ->orderByDesc('total')
            ->get();

        $cities = Member::query()
            ->whereBetween('joining_date', [$from->toDateString(), $to->toDateString()])
            ->whereNotNull('city')
            ->selectRaw('city, COUNT(*) as total')
            ->groupBy('city')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        $latest = (clone $newMembers)->with('currentMembership.plan')->latest('joining_date')->limit(100)->get();

        $total = Member::count();
        $active = Member::where('status', 'active')->count();
        $expired = Member::where('status', 'expired')->count();
        $new = (clone $newMembers)->count();

        return [
            'key' => 'members',
            'title' => 'Member Report',
            'subtitle' => 'Membership growth, plan mix and member demographics.',
            'summary' => [
                ['label' => 'Total members', 'value' => number_format($total), 'icon' => 'bi-people', 'tone' => 'primary'],
                ['label' => 'Active members', 'value' => number_format($active), 'icon' => 'bi-person-check', 'tone' => 'success'],
                ['label' => 'Expired members', 'value' => number_format($expired), 'icon' => 'bi-person-dash', 'tone' => 'warning'],
                ['label' => 'New members', 'value' => number_format($new), 'icon' => 'bi-person-plus', 'tone' => 'info'],
                ['label' => 'Active rate', 'value' => $total > 0 ? number_format(($active / $total) * 100, 1).'%' : '0%', 'icon' => 'bi-pie-chart', 'tone' => 'purple'],
                ['label' => 'Period', 'value' => $from->format('d M').' - '.$to->format('d M Y'), 'icon' => 'bi-calendar-range', 'tone' => 'dark'],
            ],
            'charts' => [
                [
                    'id' => 'reportMainChart',
                    'title' => 'Member growth',
                    'subtitle' => 'New member registrations over time.',
                    'type' => 'line',
                    'labels' => $this->monthSeries($months, $growthRows, 'total')['labels'],
                    'values' => $this->monthSeries($months, $growthRows, 'total')['values'],
                    'money' => false,
                ],
                [
                    'id' => 'reportSecondaryChart',
                    'title' => 'Plan distribution',
                    'subtitle' => 'Memberships started in the selected period.',
                    'type' => 'doughnut',
                    'labels' => $plans->pluck('plan_name')->all(),
                    'values' => $plans->pluck('total')->map(fn ($value) => (int) $value)->all(),
                    'money' => false,
                ],
                [
                    'id' => 'reportTertiaryChart',
                    'title' => 'Gender mix',
                    'subtitle' => 'New members by gender.',
                    'type' => 'doughnut',
                    'labels' => $genders->map(fn ($row) => str($row->gender)->headline()->toString())->all(),
                    'values' => $genders->pluck('total')->map(fn ($value) => (int) $value)->all(),
                    'money' => false,
                ],
            ],
            'tables' => [
                [
                    'title' => 'New members',
                    'headings' => ['Code', 'Member', 'Phone', 'Plan', 'Joined', 'Status'],
                    'rows' => $latest->map(fn (Member $member) => [
                        $member->member_code,
                        $member->full_name,
                        $member->phone,
                        $member->currentMembership?->plan?->name ?? 'No active plan',
                        $member->joining_date->format('d M Y'),
                        ucfirst($member->status),
                    ])->all(),
                ],
                [
                    'title' => 'Memberships by plan',
                    'headings' => ['Plan', 'Memberships'],
                    'rows' => $plans->map(fn ($row) => [$row->plan_name, number_format($row->total)])->all(),
                ],
                [
                    'title' => 'Members by city',
                    'headings' => ['City', 'Members'],
                    'rows' => $cities->map(fn ($row) => [$row->city, number_format($row->total)])->all(),
                ],
            ],
        ];
    }

    private function attendanceData(Carbon $from, Carbon $to): array
    {
        $base = Attendance::query()->whereBetween('attendance_date', [$from->toDateString(), $to->toDateString()]);
        $months = $this->monthBuckets($from, $to);

        if ($from->diffInDays($to) <= 31) {
            $trendRows = (clone $base)
                ->selectRaw('DATE(attendance_date) as day, COUNT(*) as total')
                ->groupByRaw('DATE(attendance_date)')
                ->orderBy('day')
                ->get()
                ->keyBy('day');

            $trend = ['labels' => [], 'values' => []];
            $cursor = $from->copy()->startOfDay();

            while ($cursor->lessThanOrEqualTo($to)) {
                $key = $cursor->format('Y-m-d');
                $trend['labels'][] = $cursor->format('d M');
                $trend['values'][] = (int) ($trendRows[$key]->total ?? 0);
                $cursor->addDay();
            }
        } else {
            $trendRows = (clone $base)
                ->selectRaw('YEAR(attendance_date) as year, MONTH(attendance_date) as month, COUNT(*) as total')
                ->groupByRaw('YEAR(attendance_date), MONTH(attendance_date)')
                ->get();

            $trend = $this->monthSeries($months, $trendRows, 'total');
        }

        $byStatus = (clone $base)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->orderByDesc('total')
            ->get();

        $byType = (clone $base)
            ->selectRaw('attendee_type, COUNT(*) as total')
            ->groupBy('attendee_type')
            ->orderByDesc('total')
            ->get();

        $uniqueMembers = (clone $base)
            ->where('attendee_type', 'member')
            ->whereNotNull('member_id')
            ->distinct()
            ->count('member_id');

        $averageDuration = (clone $base)
            ->whereNotNull('check_out')
            ->selectRaw('AVG(TIMESTAMPDIFF(MINUTE, check_in, check_out)) as average_duration')
            ->value('average_duration');

        $peak = (clone $base)
            ->selectRaw('DATE(attendance_date) as day, COUNT(*) as total')
            ->groupByRaw('DATE(attendance_date)')
            ->orderByDesc('total')
            ->first();

        $recent = (clone $base)->with(['member', 'trainer', 'staff'])->latest('check_in')->limit(100)->get();

        $topAttendees = (clone $base)
            ->with('member')
            ->where('attendee_type', 'member')
            ->whereNotNull('member_id')
            ->selectRaw('member_id, COUNT(*) as total')
            ->groupBy('member_id')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        return [
            'key' => 'attendance',
            'title' => 'Attendance Report',
            'subtitle' => 'Check-ins, attendance mix and member engagement.',
            'summary' => [
                ['label' => 'Total check-ins', 'value' => number_format((clone $base)->count()), 'icon' => 'bi-clipboard-check', 'tone' => 'primary'],
                ['label' => 'Unique members', 'value' => number_format($uniqueMembers), 'icon' => 'bi-people', 'tone' => 'success'],
                ['label' => 'Average duration', 'value' => $averageDuration ? number_format($averageDuration, 0).' min' : 'N/A', 'icon' => 'bi-stopwatch', 'tone' => 'info'],
                ['label' => 'Peak day', 'value' => $peak ? Carbon::parse($peak->day)->format('d M').' ('.$peak->total.')' : 'N/A', 'icon' => 'bi-graph-up', 'tone' => 'warning'],
                ['label' => 'Late arrivals', 'value' => number_format((clone $base)->where('status', 'late')->count()), 'icon' => 'bi-clock-history', 'tone' => 'purple'],
                ['label' => 'Absences', 'value' => number_format((clone $base)->where('status', 'absent')->count()), 'icon' => 'bi-person-x', 'tone' => 'dark'],
            ],
            'charts' => [
                [
                    'id' => 'reportMainChart',
                    'title' => 'Attendance trend',
                    'subtitle' => 'Recorded check-ins over time.',
                    'type' => 'line',
                    'labels' => $trend['labels'],
                    'values' => $trend['values'],
                    'money' => false,
                ],
                [
                    'id' => 'reportSecondaryChart',
                    'title' => 'Attendee types',
                    'subtitle' => 'Check-ins by attendee category.',
                    'type' => 'doughnut',
                    'labels' => $byType->map(fn ($row) => Attendance::TYPES[$row->attendee_type] ?? ucfirst($row->attendee_type))->all(),
                    'values' => $byType->pluck('total')->map(fn ($value) => (int) $value)->all(),
                    'money' => false,
                ],
                [
                    'id' => 'reportTertiaryChart',
                    'title' => 'Attendance status',
                    'subtitle' => 'Present, late, absent and half-day records.',
                    'type' => 'doughnut',
                    'labels' => $byStatus->map(fn ($row) => Attendance::STATUSES[$row->status] ?? ucfirst($row->status))->all(),
                    'values' => $byStatus->pluck('total')->map(fn ($value) => (int) $value)->all(),
                    'money' => false,
                ],
            ],
            'tables' => [
                [
                    'title' => 'Recent check-ins',
                    'headings' => ['Attendee', 'Type', 'Date', 'Check in', 'Check out', 'Status'],
                    'rows' => $recent->map(fn (Attendance $attendance) => [
                        $attendance->attendee_name,
                        Attendance::TYPES[$attendance->attendee_type] ?? ucfirst($attendance->attendee_type),
                        $attendance->attendance_date->format('d M Y'),
                        $attendance->check_in->format('h:i A'),
                        $attendance->check_out?->format('h:i A') ?? '-',
                        Attendance::STATUSES[$attendance->status] ?? ucfirst($attendance->status),
                    ])->all(),
                ],
                [
                    'title' => 'Top attendees',
                    'headings' => ['Member', 'Check-ins'],
                    'rows' => $topAttendees->map(fn (Attendance $attendance) => [
                        $attendance->member?->full_name ?? 'Deleted member',
                        number_format($attendance->total),
                    ])->all(),
                ],
                [
                    'title' => 'Status breakdown',
                    'headings' => ['Status', 'Records'],
                    'rows' => $byStatus->map(fn ($row) => [
                        Attendance::STATUSES[$row->status] ?? ucfirst($row->status),
                        number_format($row->total),
                    ])->all(),
                ],
            ],
        ];
    }

    private function expensesData(Carbon $from, Carbon $to): array
    {
        $base = Expense::query()->whereBetween('expense_date', [$from->toDateString(), $to->toDateString()]);
        $months = $this->monthBuckets($from, $to);

        $monthlyRows = (clone $base)
            ->selectRaw('YEAR(expense_date) as year, MONTH(expense_date) as month, SUM(amount) as total')
            ->groupByRaw('YEAR(expense_date), MONTH(expense_date)')
            ->get();

        $byCategory = (clone $base)
            ->with('category')
            ->selectRaw('expense_category_id, COUNT(*) as entries, SUM(amount) as total')
            ->groupBy('expense_category_id')
            ->orderByDesc('total')
            ->get();

        $byMethod = (clone $base)
            ->selectRaw('payment_method, COUNT(*) as entries, SUM(amount) as total')
            ->groupBy('payment_method')
            ->orderByDesc('total')
            ->get();

        $expenses = (clone $base)->with('category')->latest('expense_date')->latest('id')->limit(100)->get();

        $total = (float) (clone $base)->sum('amount');
        $count = (clone $base)->count();
        $largest = (clone $base)->max('amount');

        return [
            'key' => 'expenses',
            'title' => 'Expense Report',
            'subtitle' => 'Operational spending, categories and payment methods.',
            'summary' => [
                ['label' => 'Total expenses', 'value' => $this->money($total), 'icon' => 'bi-receipt-cutoff', 'tone' => 'primary'],
                ['label' => 'Transactions', 'value' => number_format($count), 'icon' => 'bi-list-check', 'tone' => 'info'],
                ['label' => 'Average expense', 'value' => $this->money($count > 0 ? $total / $count : 0), 'icon' => 'bi-calculator', 'tone' => 'purple'],
                ['label' => 'Largest expense', 'value' => $this->money($largest ?? 0), 'icon' => 'bi-arrow-up-right', 'tone' => 'warning'],
                ['label' => 'Categories used', 'value' => number_format($byCategory->count()), 'icon' => 'bi-tags', 'tone' => 'success'],
                ['label' => 'Payment methods', 'value' => number_format($byMethod->count()), 'icon' => 'bi-credit-card', 'tone' => 'dark'],
            ],
            'charts' => [
                [
                    'id' => 'reportMainChart',
                    'title' => 'Monthly expenses',
                    'subtitle' => 'Operational spending over time.',
                    'type' => 'bar',
                    'labels' => $this->monthSeries($months, $monthlyRows, 'total')['labels'],
                    'values' => $this->monthSeries($months, $monthlyRows, 'total')['values'],
                    'money' => true,
                ],
                [
                    'id' => 'reportSecondaryChart',
                    'title' => 'Expenses by category',
                    'subtitle' => 'Spending grouped by category.',
                    'type' => 'doughnut',
                    'labels' => $byCategory->map(fn ($row) => $row->category?->name ?? 'Deleted category')->all(),
                    'values' => $byCategory->map(fn ($row) => (float) $row->total)->all(),
                    'money' => false,
                ],
                [
                    'id' => 'reportTertiaryChart',
                    'title' => 'Expenses by method',
                    'subtitle' => 'Spending grouped by payment method.',
                    'type' => 'doughnut',
                    'labels' => $byMethod->map(fn ($row) => Expense::METHODS[$row->payment_method] ?? $row->payment_method)->all(),
                    'values' => $byMethod->map(fn ($row) => (float) $row->total)->all(),
                    'money' => false,
                ],
            ],
            'tables' => [
                [
                    'title' => 'Expense records',
                    'headings' => ['Code', 'Title', 'Category', 'Date', 'Method', 'Amount'],
                    'rows' => $expenses->map(fn (Expense $expense) => [
                        $expense->expense_code,
                        $expense->title,
                        $expense->category?->name ?? 'Deleted category',
                        $expense->expense_date->format('d M Y'),
                        Expense::METHODS[$expense->payment_method] ?? $expense->payment_method,
                        $this->money($expense->amount),
                    ])->all(),
                ],
                [
                    'title' => 'Expenses by category',
                    'headings' => ['Category', 'Entries', 'Total'],
                    'rows' => $byCategory->map(fn ($row) => [
                        $row->category?->name ?? 'Deleted category',
                        number_format($row->entries),
                        $this->money($row->total),
                    ])->all(),
                ],
                [
                    'title' => 'Expenses by method',
                    'headings' => ['Method', 'Entries', 'Total'],
                    'rows' => $byMethod->map(fn ($row) => [
                        Expense::METHODS[$row->payment_method] ?? $row->payment_method,
                        number_format($row->entries),
                        $this->money($row->total),
                    ])->all(),
                ],
            ],
        ];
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

        return $months ?: [now()->startOfMonth()];
    }

    private function monthSeries(array $months, $rows, string $valueKey): array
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

    private function money(mixed $value): string
    {
        return config('gym.currency_symbol').' '.number_format((float) $value, 0);
    }

    private function csv(array $data, string $period, string $filename): Response
    {
        $rows = [
            [$data['title']],
            ['Period', $period],
            ['Generated', now()->format('d M Y, h:i A')],
            [],
        ];

        foreach ($data['summary'] as $item) {
            $rows[] = [$item['label'], $item['value']];
        }

        $rows[] = [];

        foreach ($data['tables'] as $table) {
            $rows[] = [$table['title']];
            $rows[] = $table['headings'];

            foreach ($table['rows'] as $row) {
                $rows[] = array_values($row);
            }

            $rows[] = [];
        }

        return response()->streamDownload(function () use ($rows) {
            $handle = fopen('php://output', 'w');

            foreach ($rows as $row) {
                fputcsv($handle, array_map(fn ($value) => $this->csvValue((string) $value), $row));
            }

            fclose($handle);
        }, $filename.'.csv', ['Content-Type' => 'text/csv']);
    }

    private function csvValue(string $value): string
    {
        if ($value !== '' && in_array($value[0], ['=', '+', '-', '@'], true)) {
            return "'".$value;
        }

        return $value;
    }
}
