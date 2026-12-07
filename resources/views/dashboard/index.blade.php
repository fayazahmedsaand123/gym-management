@extends('layouts.app')

@section('title', 'Dashboard')
@section('subtitle', 'Business overview and daily operations at a glance.')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Overview</li>
@endsection

@section('content')
    <div class="dashboard-hero mb-4">
        <div class="row g-4 align-items-center">
            <div class="col-xl-7">
                <div class="hero-eyebrow">{{ now()->format('l, d F Y') }} &middot; {{ config('gym.name') }}</div>
                <h2 class="hero-title">Train hard. <span>Manage smarter.</span></h2>
                <p class="hero-text mb-3">Welcome back, {{ str(auth()->user()->name)->explode(' ')->first() }}. Here is what is happening across your gym today.</p>

                <div class="d-flex flex-wrap gap-2">
                    @if (\Illuminate\Support\Facades\Route::has('members.create'))
                        <a href="{{ route('members.create') }}" class="btn btn-accent btn-sm">
                            <i class="bi bi-person-plus me-1"></i> Add Member
                        </a>
                    @endif
                    @if (\Illuminate\Support\Facades\Route::has('payments.create'))
                        <a href="{{ route('payments.create') }}" class="btn btn-dark-soft btn-sm">
                            <i class="bi bi-credit-card me-1"></i> Add Payment
                        </a>
                    @endif
                    @if (\Illuminate\Support\Facades\Route::has('classes.index'))
                        <a href="{{ route('classes.index') }}" class="btn btn-light btn-sm">
                            <i class="bi bi-calendar-plus me-1"></i> Manage Classes
                        </a>
                    @endif
                    @if (\Illuminate\Support\Facades\Route::has('expenses.index'))
                        <a href="{{ route('expenses.index') }}" class="btn btn-light btn-sm">
                            <i class="bi bi-receipt me-1"></i> Add Expense
                        </a>
                    @endif
                </div>
            </div>

            <div class="col-xl-5">
                <form method="GET" action="{{ route('dashboard') }}" class="hero-filter">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="small fw-semibold text-muted">Reporting period</span>
                        <span class="small text-muted">{{ $from->format('d M Y') }} - {{ $to->format('d M Y') }}</span>
                    </div>
                    <div class="row g-2">
                        <div class="col-6">
                            <label for="from" class="form-label small">From</label>
                            <input id="from" type="date" name="from" value="{{ $from->format('Y-m-d') }}" class="form-control form-control-sm">
                        </div>
                        <div class="col-6">
                            <label for="to" class="form-label small">To</label>
                            <input id="to" type="date" name="to" value="{{ $to->format('Y-m-d') }}" class="form-control form-control-sm">
                        </div>
                        <div class="col-12 d-flex gap-2 mt-3">
                            <button type="submit" class="btn btn-accent btn-sm flex-grow-1">
                                <i class="bi bi-funnel me-1"></i> Apply Filter
                            </button>
                            <a href="{{ route('dashboard') }}" class="btn btn-light btn-sm">Reset</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="row row-cols-2 row-cols-md-3 row-cols-xl-5 g-3 mb-4">
        <div class="col">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="stat-icon"><i class="bi bi-people"></i></span>
                </div>
                <div class="stat-value">{{ number_format($stats['total_members']) }}</div>
                <div class="stat-label">Total Members</div>
            </div>
        </div>

        <div class="col">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="stat-icon"><i class="bi bi-person-check"></i></span>
                </div>
                <div class="stat-value">{{ number_format($stats['active_members']) }}</div>
                <div class="stat-label">Active Members</div>
            </div>
        </div>

        <div class="col">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="stat-icon stat-icon-danger"><i class="bi bi-person-dash"></i></span>
                </div>
                <div class="stat-value">{{ number_format($stats['expired_members']) }}</div>
                <div class="stat-label">Expired Members</div>
            </div>
        </div>

        <div class="col">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="stat-icon"><i class="bi bi-person-plus"></i></span>
                    @if ($trends['new_members'] !== null)
                        <span class="trend {{ $trends['new_members'] >= 0 ? 'trend-up' : 'trend-down' }}">
                            <i class="bi bi-arrow-{{ $trends['new_members'] >= 0 ? 'up' : 'down' }}"></i>
                            {{ abs($trends['new_members']) }}%
                        </span>
                    @endif
                </div>
                <div class="stat-value">{{ number_format($stats['new_members_this_month']) }}</div>
                <div class="stat-label">New This Month</div>
            </div>
        </div>

        <div class="col">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="stat-icon"><i class="bi bi-cash-stack"></i></span>
                </div>
                <div class="stat-value">{{ config('gym.currency_symbol') }} {{ number_format($stats['total_revenue'], 0) }}</div>
                <div class="stat-label">Total Revenue</div>
            </div>
        </div>

        <div class="col">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="stat-icon"><i class="bi bi-graph-up-arrow"></i></span>
                    @if ($trends['revenue'] !== null)
                        <span class="trend {{ $trends['revenue'] >= 0 ? 'trend-up' : 'trend-down' }}">
                            <i class="bi bi-arrow-{{ $trends['revenue'] >= 0 ? 'up' : 'down' }}"></i>
                            {{ abs($trends['revenue']) }}%
                        </span>
                    @endif
                </div>
                <div class="stat-value">{{ config('gym.currency_symbol') }} {{ number_format($stats['monthly_revenue'], 0) }}</div>
                <div class="stat-label">Monthly Revenue</div>
            </div>
        </div>

        <div class="col">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="stat-icon stat-icon-warning"><i class="bi bi-exclamation-circle"></i></span>
                </div>
                <div class="stat-value">{{ number_format($stats['pending_payments']) }}</div>
                <div class="stat-label">Pending Payments</div>
                <div class="small text-muted mt-1">{{ config('gym.currency_symbol') }} {{ number_format($stats['pending_payments_amount'], 0) }} outstanding</div>
            </div>
        </div>

        <div class="col">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="stat-icon"><i class="bi bi-person-badge"></i></span>
                </div>
                <div class="stat-value">{{ number_format($stats['total_trainers']) }}</div>
                <div class="stat-label">Total Trainers</div>
            </div>
        </div>

        <div class="col">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="stat-icon"><i class="bi bi-calendar2-week"></i></span>
                </div>
                <div class="stat-value">{{ number_format($stats['classes_today']) }}</div>
                <div class="stat-label">Classes Today</div>
            </div>
        </div>

        <div class="col">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="stat-icon stat-icon-danger"><i class="bi bi-receipt-cutoff"></i></span>
                    @if ($trends['expenses'] !== null)
                        <span class="trend {{ $trends['expenses'] <= 0 ? 'trend-up' : 'trend-down' }}">
                            <i class="bi bi-arrow-{{ $trends['expenses'] <= 0 ? 'down' : 'up' }}"></i>
                            {{ abs($trends['expenses']) }}%
                        </span>
                    @endif
                </div>
                <div class="stat-value">{{ config('gym.currency_symbol') }} {{ number_format($stats['total_expenses'], 0) }}</div>
                <div class="stat-label">Total Expenses</div>
            </div>
        </div>
    </div>

    @can('permission', 'classes.view')
        @php($featuredSchedules = $todaySchedules->filter(fn ($schedule) => $schedule->gymClass)->take(3))
        @if ($featuredSchedules->isNotEmpty())
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
                <div>
                    <div class="hero-eyebrow mb-1">Today at the club</div>
                    <h2 class="chart-title mb-1">Featured training</h2>
                    <p class="chart-subtitle mb-0">High-energy sessions happening today.</p>
                </div>
                <a href="{{ route('classes.schedule') }}" class="btn btn-light btn-sm">
                    Full schedule <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

            <div class="row g-4 mb-4">
                @foreach ($featuredSchedules as $schedule)
                    <div class="col-md-4">
                        <a href="{{ route('classes.show', $schedule->gymClass) }}" class="gym-feature-card"
                           style="background-image: url('{{ $schedule->gymClass->image_url ?: 'https://images.unsplash.com/photo-1518611012118-696072aa579a?w=800' }}')">
                            <div class="gym-feature-body">
                                <span class="gym-feature-eyebrow">
                                    <i class="bi bi-lightning-charge-fill"></i>
                                    Today &middot; {{ \Carbon\Carbon::parse($schedule->start_time)->format('h:i A') }}
                                </span>
                                <h3 class="gym-feature-title">{{ $schedule->gymClass->name }}</h3>
                                <div class="gym-feature-meta">
                                    {{ $schedule->gymClass->trainer?->full_name ?? 'Coach assigned soon' }}
                                    @if ($schedule->gymClass->room)
                                        &middot; {{ $schedule->gymClass->room }}
                                    @endif
                                </div>
                                <span class="gym-feature-link">View class <i class="bi bi-arrow-right"></i></span>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        @endif
    @endcan

    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
        <div>
            <div class="hero-eyebrow mb-1">Inside GYMCORE</div>
            <h2 class="chart-title mb-1">Explore the club</h2>
            <p class="chart-subtitle mb-0">Everything members need to train, recover and stay consistent.</p>
        </div>
    </div>

    <div class="row row-cols-2 row-cols-lg-4 g-3 mb-4">
        @can('permission', 'equipment.view')
            <div class="col">
                <a href="{{ route('equipment.index') }}" class="gym-service-card"
                   style="background-image: url('https://images.unsplash.com/photo-1534438327276-14e5300c3a48?w=600')">
                    <div class="gym-service-body">
                        <div class="gym-service-title">Strength floor</div>
                        <div class="gym-service-caption">Premium equipment</div>
                    </div>
                </a>
            </div>
        @endcan
        @can('permission', 'classes.view')
            <div class="col">
                <a href="{{ route('classes.index') }}" class="gym-service-card"
                   style="background-image: url('https://images.unsplash.com/photo-1518611012118-696072aa579a?w=600')">
                    <div class="gym-service-body">
                        <div class="gym-service-title">Group energy</div>
                        <div class="gym-service-caption">Classes every day</div>
                    </div>
                </a>
            </div>
        @endcan
        @can('permission', 'trainers.view')
            <div class="col">
                <a href="{{ route('trainers.index') }}" class="gym-service-card"
                   style="background-image: url('https://images.unsplash.com/photo-1567013127542-490d757e51fc?w=600')">
                    <div class="gym-service-body">
                        <div class="gym-service-title">Expert coaching</div>
                        <div class="gym-service-caption">Train with purpose</div>
                    </div>
                </a>
            </div>
        @endcan
        @can('permission', 'classes.view')
            <div class="col">
                <a href="{{ route('classes.schedule') }}" class="gym-service-card"
                   style="background-image: url('https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=600')">
                    <div class="gym-service-body">
                        <div class="gym-service-title">Recovery &amp; mobility</div>
                        <div class="gym-service-caption">Move better, recover faster</div>
                    </div>
                </a>
            </div>
        @endcan
    </div>

    <div class="row g-4 mb-4">
        <div class="col-12 col-xl-8">
            <div class="card h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h2 class="chart-title">Monthly Revenue</h2>
                            <p class="chart-subtitle">Paid payments across the selected period.</p>
                        </div>
                        <span class="badge-soft badge-soft-success">Revenue</span>
                    </div>
                    <div class="chart-wrap"><canvas id="revenueChart"></canvas></div>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-4">
            <div class="card h-100">
                <div class="card-body p-4">
                    <h2 class="chart-title">Membership Plan Distribution</h2>
                    <p class="chart-subtitle">Memberships started in the selected period.</p>
                    <div class="chart-wrap chart-wrap-sm"><canvas id="plansChart"></canvas></div>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-6">
            <div class="card h-100">
                <div class="card-body p-4">
                    <h2 class="chart-title">Member Growth</h2>
                    <p class="chart-subtitle">New members joined over time.</p>
                    <div class="chart-wrap"><canvas id="membersChart"></canvas></div>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-6">
            <div class="card h-100">
                <div class="card-body p-4">
                    <h2 class="chart-title">Attendance Trends</h2>
                    <p class="chart-subtitle">Recorded check-ins in the selected period.</p>
                    <div class="chart-wrap"><canvas id="attendanceChart"></canvas></div>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-6">
            <div class="card h-100">
                <div class="card-body p-4">
                    <h2 class="chart-title">Payment Statistics</h2>
                    <p class="chart-subtitle">Payment status breakdown.</p>
                    <div class="chart-wrap chart-wrap-sm"><canvas id="paymentsChart"></canvas></div>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-6">
            <div class="card h-100">
                <div class="card-body p-4">
                    <h2 class="chart-title">Monthly Expenses</h2>
                    <p class="chart-subtitle">Operational spending over time.</p>
                    <div class="chart-wrap"><canvas id="expensesChart"></canvas></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-12 col-xl-6">
            <div class="card h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="chart-title mb-0">Recent Members</h2>
                        @if (\Illuminate\Support\Facades\Route::has('members.index'))
                            <a href="{{ route('members.index') }}" class="small">View all</a>
                        @endif
                    </div>
                    @forelse ($recentMembers as $member)
                        <div class="list-row">
                            <span class="avatar-circle">
                                @if ($member->photo_url)
                                    <img src="{{ $member->photo_url }}" alt="{{ $member->full_name }}">
                                @else
                                    {{ str($member->full_name)->substr(0, 1)->upper() }}
                                @endif
                            </span>
                            <div class="flex-grow-1 min-w-0">
                                <div class="fw-semibold text-truncate">{{ $member->full_name }}</div>
                                <div class="small text-muted">{{ $member->member_code }} &middot; {{ $member->joining_date->format('d M Y') }}</div>
                            </div>
                            <div class="text-end">
                                <div class="small fw-semibold">{{ $member->currentMembership?->plan?->name ?? 'No plan' }}</div>
                                <span class="badge-soft {{ $member->status === 'active' ? 'badge-soft-success' : 'badge-soft-muted' }}">{{ ucfirst($member->status) }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="empty-state"><i class="bi bi-people"></i><p>No members have been added yet.</p></div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-6">
            <div class="card h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="chart-title mb-0">Recent Payments</h2>
                        @if (\Illuminate\Support\Facades\Route::has('payments.index'))
                            <a href="{{ route('payments.index') }}" class="small">View all</a>
                        @endif
                    </div>
                    @forelse ($recentPayments as $payment)
                        <div class="list-row">
                            <span class="stat-icon stat-icon-sm">
                                <i class="bi bi-{{ $payment->status === 'paid' ? 'check2-circle' : 'hourglass-split' }}"></i>
                            </span>
                            <div class="flex-grow-1 min-w-0">
                                <div class="fw-semibold text-truncate">{{ $payment->member?->full_name ?? 'Deleted member' }}</div>
                                <div class="small text-muted">{{ $payment->payment_code }} &middot; {{ $payment->payment_date->format('d M Y') }}</div>
                            </div>
                            <div class="text-end">
                                <div class="fw-semibold">{{ config('gym.currency_symbol') }} {{ number_format($payment->total, 0) }}</div>
                                <span class="badge-soft {{ $payment->status === 'paid' ? 'badge-soft-success' : ($payment->status === 'overdue' ? 'badge-soft-danger' : 'badge-soft-warning') }}">{{ ucfirst($payment->status) }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="empty-state"><i class="bi bi-credit-card"></i><p>No payments recorded yet.</p></div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-12 col-xl-4">
            <div class="card h-100">
                <div class="card-body p-4">
                    <h2 class="chart-title mb-3">Today's Class Schedule</h2>
                    @forelse ($todaySchedules as $schedule)
                        <div class="list-row">
                            <span class="media-thumb">
                                @if ($schedule->gymClass?->image_url)
                                    <img src="{{ $schedule->gymClass->image_url }}" alt="{{ $schedule->gymClass->name }}">
                                @else
                                    <i class="bi bi-calendar-event"></i>
                                @endif
                            </span>
                            <div class="flex-grow-1 min-w-0">
                                <div class="fw-semibold text-truncate">{{ $schedule->gymClass?->name ?? 'Class' }}</div>
                                <div class="small text-muted">{{ $schedule->gymClass?->trainer?->full_name ?? 'No trainer' }}</div>
                            </div>
                            <div class="small text-end">
                                <div class="fw-semibold">{{ \Carbon\Carbon::parse($schedule->start_time)->format('h:i A') }}</div>
                                <div class="text-muted">{{ \Carbon\Carbon::parse($schedule->end_time)->format('h:i A') }}</div>
                            </div>
                        </div>
                    @empty
                        <div class="empty-state"><i class="bi bi-calendar2-week"></i><p>No classes scheduled for today.</p></div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-4">
            <div class="card h-100">
                <div class="card-body p-4">
                    <h2 class="chart-title mb-3">Expiring Memberships</h2>
                    @forelse ($expiringMemberships as $membership)
                        <div class="list-row">
                            <span class="avatar-circle">
                                @if ($membership->member?->photo_url)
                                    <img src="{{ $membership->member->photo_url }}" alt="{{ $membership->member->full_name }}">
                                @else
                                    <i class="bi bi-hourglass-split"></i>
                                @endif
                            </span>
                            <div class="flex-grow-1 min-w-0">
                                <div class="fw-semibold text-truncate">{{ $membership->member?->full_name ?? 'Member' }}</div>
                                <div class="small text-muted">{{ $membership->plan?->name ?? 'Plan' }}</div>
                            </div>
                            <div class="text-end small">
                                <div class="fw-semibold">{{ $membership->end_date->format('d M') }}</div>
                                <div class="text-muted">{{ max(0, (int) now()->startOfDay()->diffInDays($membership->end_date, false)) }} days</div>
                            </div>
                        </div>
                    @empty
                        <div class="empty-state"><i class="bi bi-check2-circle"></i><p>No memberships expiring soon.</p></div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-4">
            <div class="card h-100">
                <div class="card-body p-4">
                    <h2 class="chart-title mb-3">Pending Payments</h2>
                    @forelse ($pendingPaymentsList as $payment)
                        <div class="list-row">
                            <span class="avatar-circle">
                                @if ($payment->member?->photo_url)
                                    <img src="{{ $payment->member->photo_url }}" alt="{{ $payment->member->full_name }}">
                                @else
                                    <i class="bi bi-exclamation-circle"></i>
                                @endif
                            </span>
                            <div class="flex-grow-1 min-w-0">
                                <div class="fw-semibold text-truncate">{{ $payment->member?->full_name ?? 'Deleted member' }}</div>
                                <div class="small text-muted">
                                    Due {{ $payment->due_date ? $payment->due_date->format('d M Y') : 'not set' }}
                                </div>
                            </div>
                            <div class="text-end">
                                <div class="fw-semibold">{{ config('gym.currency_symbol') }} {{ number_format($payment->total, 0) }}</div>
                                <span class="badge-soft {{ $payment->status === 'overdue' ? 'badge-soft-danger' : 'badge-soft-warning' }}">{{ ucfirst($payment->status) }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="empty-state"><i class="bi bi-wallet2"></i><p>No outstanding payments.</p></div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-4">
            <h2 class="chart-title mb-3">Recent Activities</h2>
            @forelse ($recentActivities as $activity)
                <div class="activity-row">
                    <span class="activity-dot"></span>
                    <div class="flex-grow-1 min-w-0">
                        <div class="small">
                            <span class="fw-semibold">{{ $activity->user?->name ?? 'System' }}</span>
                            {{ $activity->description ?? $activity->action }}
                        </div>
                        <div class="small text-muted">{{ $activity->created_at->diffForHumans() }}</div>
                    </div>
                </div>
            @empty
                <div class="empty-state"><i class="bi bi-activity"></i><p>No activity has been recorded yet.</p></div>
            @endforelse
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof Chart === 'undefined') {
            return;
        }

        const chartData = @json($charts);
        const currency = @json(config('gym.currency_symbol'));
        const lime = '#b7f34a';
        const limeBorder = '#8fce33';
        const darkGreen = '#2f6b3c';
        const amber = '#f0ad4e';
        const red = '#e55353';
        const grey = '#9aa0a6';
        const palette = [lime, darkGreen, amber, red, grey];

        Chart.defaults.font.family = "'Inter', 'Segoe UI', system-ui, sans-serif";
        Chart.defaults.color = '#6b7280';
        Chart.defaults.borderColor = '#eef0f3';

        const money = (value) => currency + ' ' + new Intl.NumberFormat().format(value);
        const number = (value) => new Intl.NumberFormat().format(value);
        const grid = { color: '#eef0f3', drawBorder: false };
        const ticks = { color: '#9aa0a6', font: { size: 11 } };

        function barChart(id, data, color, border, moneyTooltip) {
            const element = document.getElementById(id);
            if (!element) return;

            new Chart(element, {
                type: 'bar',
                data: {
                    labels: data.labels,
                    datasets: [{
                        data: data.values,
                        backgroundColor: color,
                        borderColor: border,
                        borderWidth: 1,
                        borderRadius: 6,
                        maxBarThickness: 28
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: (context) => moneyTooltip ? money(context.parsed.y) : number(context.parsed.y)
                            }
                        }
                    },
                    scales: {
                        x: { grid: { display: false }, ticks: ticks },
                        y: { beginAtZero: true, grid: grid, ticks: ticks }
                    }
                }
            });
        }

        function lineChart(id, data, border, fill) {
            const element = document.getElementById(id);
            if (!element) return;

            new Chart(element, {
                type: 'line',
                data: {
                    labels: data.labels,
                    datasets: [{
                        data: data.values,
                        borderColor: border,
                        backgroundColor: fill,
                        fill: true,
                        tension: 0.35,
                        pointRadius: 2,
                        pointHoverRadius: 4,
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: { label: (context) => number(context.parsed.y) }
                        }
                    },
                    scales: {
                        x: { grid: { display: false }, ticks: ticks },
                        y: { beginAtZero: true, grid: grid, ticks: ticks }
                    }
                }
            });
        }

        function doughnutChart(id, data) {
            const element = document.getElementById(id);
            if (!element) return;

            new Chart(element, {
                type: 'doughnut',
                data: {
                    labels: data.labels.length ? data.labels : ['No data'],
                    datasets: [{
                        data: data.values.length ? data.values : [1],
                        backgroundColor: data.values.length ? palette : ['#eef0f3'],
                        borderWidth: 0,
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '68%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { boxWidth: 10, boxHeight: 10, usePointStyle: true, padding: 12, font: { size: 11 } }
                        },
                        tooltip: {
                            callbacks: { label: (context) => context.label + ': ' + number(context.parsed) }
                        }
                    }
                }
            });
        }

        barChart('revenueChart', chartData.revenue, 'rgba(183, 243, 74, 0.75)', limeBorder, true);
        lineChart('membersChart', chartData.members, darkGreen, 'rgba(47, 107, 60, 0.08)');
        lineChart('attendanceChart', chartData.attendance, '#4a5a2a', 'rgba(183, 243, 74, 0.12)');
        barChart('expensesChart', chartData.expenses, 'rgba(240, 173, 78, 0.75)', amber, true);
        doughnutChart('paymentsChart', chartData.payments);
        doughnutChart('plansChart', chartData.plans);
    });
</script>
@endpush
