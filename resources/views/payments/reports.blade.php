@extends('layouts.app')

@section('title', 'Payment Reports')
@section('subtitle', 'Revenue summary and collection breakdown.')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('payments.index') }}">Payments</a></li>
    <li class="breadcrumb-item active" aria-current="page">Reports</li>
@endsection

@section('actions')
    <a href="{{ route('payments.index') }}" class="btn btn-light btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Payments
    </a>
@endsection

@section('content')
    <div class="card mb-3">
        <div class="card-body p-4">
            <form method="GET" action="{{ route('payments.reports') }}" class="row g-2 align-items-end">
                <div class="col-6 col-lg-3">
                    <label for="from" class="form-label">From</label>
                    <input id="from" type="date" name="from" value="{{ $from->toDateString() }}" class="form-control" required>
                </div>
                <div class="col-6 col-lg-3">
                    <label for="to" class="form-label">To</label>
                    <input id="to" type="date" name="to" value="{{ $to->toDateString() }}" class="form-control" required>
                </div>
                <div class="col-6 col-lg-2">
                    <button type="submit" class="btn btn-dark-soft w-100">
                        <i class="bi bi-funnel me-1"></i> Apply
                    </button>
                </div>
                <div class="col-6 col-lg-2">
                    <a href="{{ route('payments.reports') }}" class="btn btn-light w-100">This month</a>
                </div>
            </form>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-6 col-xl-4">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-cash-stack"></i></span>
                    <span class="stat-label">Collected</span>
                </div>
                <div class="stat-value">{{ config('gym.currency_symbol') }}{{ number_format($stats['collected'], 0) }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-4">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-hourglass-split"></i></span>
                    <span class="stat-label">Outstanding</span>
                </div>
                <div class="stat-value">{{ config('gym.currency_symbol') }}{{ number_format($stats['outstanding'], 0) }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-4">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-receipt"></i></span>
                    <span class="stat-label">Transactions</span>
                </div>
                <div class="stat-value">{{ number_format($stats['transactions']) }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-4">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-calculator"></i></span>
                    <span class="stat-label">Billed amount</span>
                </div>
                <div class="stat-value">{{ config('gym.currency_symbol') }}{{ number_format($stats['billed'], 0) }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-4">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-percent"></i></span>
                    <span class="stat-label">Discounts</span>
                </div>
                <div class="stat-value">{{ config('gym.currency_symbol') }}{{ number_format($stats['discounts'], 0) }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-4">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-graph-up-arrow"></i></span>
                    <span class="stat-label">Average payment</span>
                </div>
                <div class="stat-value">{{ config('gym.currency_symbol') }}{{ number_format($stats['average'], 0) }}</div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-12 col-xl-6">
            <div class="card h-100">
                <div class="card-body p-4">
                    <h3 class="chart-title mb-3">Collected by type</h3>
                    <div class="table-responsive">
                        <table class="table table-clean align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Type</th>
                                    <th class="text-end">Transactions</th>
                                    <th class="text-end">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($byType as $row)
                                    <tr>
                                        <td class="fw-semibold">{{ \App\Models\Payment::TYPES[$row->payment_type] ?? ucfirst($row->payment_type) }}</td>
                                        <td class="text-end">{{ number_format($row->transactions) }}</td>
                                        <td class="text-end fw-semibold">{{ config('gym.currency_symbol') }}{{ number_format($row->total, 0) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-4">No paid payments in this period.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-6">
            <div class="card h-100">
                <div class="card-body p-4">
                    <h3 class="chart-title mb-3">Collected by method</h3>
                    <div class="table-responsive">
                        <table class="table table-clean align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Method</th>
                                    <th class="text-end">Transactions</th>
                                    <th class="text-end">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($byMethod as $row)
                                    <tr>
                                        <td class="fw-semibold">{{ \App\Models\Payment::METHODS[$row->payment_method] ?? $row->payment_method }}</td>
                                        <td class="text-end">{{ number_format($row->transactions) }}</td>
                                        <td class="text-end fw-semibold">{{ config('gym.currency_symbol') }}{{ number_format($row->total, 0) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-4">No paid payments in this period.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
