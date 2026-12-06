@extends('layouts.app')

@section('title', $report['title'])
@section('subtitle', $report['subtitle'])

@section('breadcrumb')
    <li class="breadcrumb-item">Reports</li>
    <li class="breadcrumb-item active" aria-current="page">{{ str_replace(' Report', '', $report['title']) }}</li>
@endsection

@section('actions')
    @include('reports._export-buttons')
@endsection

@section('content')
    <div class="card mb-4 report-filter-card no-print">
        <div class="card-body p-4">
            <form method="GET" action="{{ route('reports.'.$report['key']) }}" class="row g-2 align-items-end">
                <div class="col-6 col-lg-3">
                    <label for="from" class="form-label">From</label>
                    <input id="from" type="date" name="from" value="{{ $from->toDateString() }}" class="form-control" required>
                </div>
                <div class="col-6 col-lg-3">
                    <label for="to" class="form-label">To</label>
                    <input id="to" type="date" name="to" value="{{ $to->toDateString() }}" class="form-control" required>
                </div>
                <div class="col-6 col-lg-2">
                    <button type="submit" class="btn btn-accent w-100">
                        <i class="bi bi-funnel me-1"></i> Apply
                    </button>
                </div>
                <div class="col-6 col-lg-4">
                    <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                        <a href="{{ route('reports.'.$report['key'], ['from' => now()->startOfMonth()->toDateString(), 'to' => now()->endOfMonth()->toDateString()]) }}"
                           class="btn btn-light btn-sm">This month</a>
                        <a href="{{ route('reports.'.$report['key'], ['from' => now()->subMonthNoOverflow()->startOfMonth()->toDateString(), 'to' => now()->subMonthNoOverflow()->endOfMonth()->toDateString()]) }}"
                           class="btn btn-light btn-sm">Last month</a>
                        <a href="{{ route('reports.'.$report['key'], ['from' => today()->subDays(89)->toDateString(), 'to' => today()->toDateString()]) }}"
                           class="btn btn-light btn-sm">90 days</a>
                        <a href="{{ route('reports.'.$report['key'], ['from' => now()->startOfYear()->toDateString(), 'to' => now()->endOfYear()->toDateString()]) }}"
                           class="btn btn-light btn-sm">This year</a>
                    </div>
                </div>
            </form>
            <div class="small text-muted mt-2">Showing {{ $period }}</div>
        </div>
    </div>

    <div class="row row-cols-2 row-cols-md-3 row-cols-xl-6 g-3 mb-4 report-summary">
        @foreach ($report['summary'] as $item)
            <div class="col">
                <div class="stat-card stat-card-gradient tone-{{ $item['tone'] }}">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="stat-icon stat-icon-sm"><i class="bi {{ $item['icon'] }}"></i></span>
                    </div>
                    <div class="stat-value">{{ $item['value'] }}</div>
                    <div class="stat-label">{{ $item['label'] }}</div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-4 mb-4">
        @foreach ($report['charts'] as $index => $chart)
            <div class="col-12 col-xl-{{ $index === 0 ? '6' : '3' }}">
                <div class="card h-100">
                    <div class="card-body p-4">
                        <h2 class="chart-title">{{ $chart['title'] }}</h2>
                        <p class="chart-subtitle">{{ $chart['subtitle'] }}</p>
                        <div class="chart-wrap"><canvas id="{{ $chart['id'] }}"></canvas></div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    @foreach ($report['tables'] as $table)
        <div class="card mb-4 report-table-card">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="chart-title mb-0">{{ $table['title'] }}</h2>
                    <span class="badge-soft badge-soft-muted">{{ number_format(count($table['rows'])) }} rows</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-clean align-middle mb-0">
                        <thead>
                            <tr>
                                @foreach ($table['headings'] as $heading)
                                    <th @if ($loop->last) class="text-end" @endif>{{ $heading }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($table['rows'] as $row)
                                <tr>
                                    @foreach ($row as $cell)
                                        <td @if ($loop->last) class="text-end fw-semibold" @endif>{{ $cell }}</td>
                                    @endforeach
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ count($table['headings']) }}" class="text-center text-muted py-4">
                                        No records found for this period.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endforeach
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof Chart === 'undefined') {
            return;
        }

        const charts = @json($report['charts']);
        const currency = @json(config('gym.currency_symbol'));
        const palette = ['#7c3aed', '#0ea5e9', '#10b981', '#f59e0b', '#ef4444', '#64748b', '#d946ef'];

        Chart.defaults.font.family = "'Inter', 'Segoe UI', system-ui, sans-serif";
        Chart.defaults.color = '#6b7280';
        Chart.defaults.borderColor = '#eef0f3';

        const money = (value) => currency + ' ' + new Intl.NumberFormat().format(value);
        const number = (value) => new Intl.NumberFormat().format(value);

        charts.forEach((config) => {
            const element = document.getElementById(config.id);

            if (!element) {
                return;
            }

            const hasData = config.values.length > 0;
            const doughnut = config.type === 'doughnut';
            const values = hasData ? config.values : [doughnut ? 1 : 0];

            new Chart(element, {
                type: config.type,
                data: {
                    labels: config.labels.length ? config.labels : ['No data'],
                    datasets: [{
                        data: values,
                        backgroundColor: doughnut ? (hasData ? palette : ['#eef0f3']) : 'rgba(124, 58, 237, 0.75)',
                        borderColor: config.type === 'line' ? '#7c3aed' : 'rgba(124, 58, 237, 0.9)',
                        fill: config.type === 'line',
                        tension: 0.35,
                        borderWidth: config.type === 'line' ? 2 : 1,
                        pointRadius: 2,
                        pointHoverRadius: 4,
                        borderRadius: 6,
                        maxBarThickness: 32,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: doughnut ? '68%' : undefined,
                    plugins: {
                        legend: {
                            display: doughnut,
                            position: 'bottom',
                            labels: { boxWidth: 10, boxHeight: 10, usePointStyle: true, padding: 12, font: { size: 11 } }
                        },
                        tooltip: {
                            callbacks: {
                                label: (context) => {
                                    const value = doughnut ? context.parsed : context.parsed.y;
                                    return context.label + ': ' + (config.money ? money(value) : number(value));
                                }
                            }
                        }
                    },
                    scales: doughnut ? {} : {
                        x: { grid: { display: false } },
                        y: { beginAtZero: true, grid: { color: '#eef0f3', drawBorder: false } }
                    }
                }
            });
        });
    });
</script>
@endpush
