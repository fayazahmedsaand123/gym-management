@extends('layouts.app')

@section('title', 'Payments')
@section('subtitle', 'Track member payments, dues and collection history.')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Payments</li>
@endsection

@section('actions')
    <a href="{{ route('payments.reports') }}" class="btn btn-light btn-sm">
        <i class="bi bi-graph-up me-1"></i> Reports
    </a>
    @can('permission', 'payments.create')
        <a href="{{ route('payments.create') }}" class="btn btn-accent btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Add Payment
        </a>
    @endcan
@endsection

@section('content')
    <div class="row g-3 mb-3">
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-cash-coin"></i></span>
                    <span class="stat-label">Collected</span>
                </div>
                <div class="stat-value">{{ config('gym.currency_symbol') }}{{ number_format($stats['collected'], 0) }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-hourglass-split"></i></span>
                    <span class="stat-label">Outstanding</span>
                </div>
                <div class="stat-value">{{ config('gym.currency_symbol') }}{{ number_format($stats['pending'], 0) }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-receipt"></i></span>
                    <span class="stat-label">Transactions</span>
                </div>
                <div class="stat-value">{{ number_format($stats['transactions']) }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-calendar-day"></i></span>
                    <span class="stat-label">Collected today</span>
                </div>
                <div class="stat-value">{{ config('gym.currency_symbol') }}{{ number_format($stats['today'], 0) }}</div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-4">
            <form method="GET" action="{{ route('payments.index') }}" class="row g-2 align-items-end mb-4">
                <div class="col-12 col-lg-3">
                    <label for="search" class="form-label">Search</label>
                    <input id="search" type="text" name="search" value="{{ $search }}" class="form-control"
                           placeholder="Payment code, member, reference">
                </div>
                <div class="col-6 col-lg-2">
                    <label for="status" class="form-label">Status</label>
                    <select id="status" name="status" class="form-select">
                        <option value="">All statuses</option>
                        @foreach ($statuses as $value => $label)
                            <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-lg-2">
                    <label for="type" class="form-label">Type</label>
                    <select id="type" name="type" class="form-select">
                        <option value="">All types</option>
                        @foreach ($types as $value => $label)
                            <option value="{{ $value }}" @selected($type === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-lg-2">
                    <label for="method" class="form-label">Method</label>
                    <select id="method" name="method" class="form-select">
                        <option value="">All methods</option>
                        @foreach ($methods as $value => $label)
                            <option value="{{ $value }}" @selected($method === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-3 col-lg-1">
                    <label for="from" class="form-label">From</label>
                    <input id="from" type="date" name="from" value="{{ $from }}" class="form-control">
                </div>
                <div class="col-3 col-lg-1">
                    <label for="to" class="form-label">To</label>
                    <input id="to" type="date" name="to" value="{{ $to }}" class="form-control">
                </div>
                <div class="col-6 col-lg-1">
                    <button type="submit" class="btn btn-dark-soft w-100" title="Filter">
                        <i class="bi bi-funnel"></i>
                    </button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-clean align-middle">
                    <thead>
                        <tr>
                            <th>Payment</th>
                            <th>Member</th>
                            <th>Type</th>
                            <th>Amount</th>
                            <th>Method</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($payments as $payment)
                            <tr>
                                <td>
                                    <a href="{{ route('payments.show', $payment) }}" class="fw-semibold text-dark">
                                        {{ $payment->payment_code }}
                                    </a>
                                    @if ($payment->reference)
                                        <div class="text-muted small">Ref: {{ $payment->reference }}</div>
                                    @endif
                                </td>
                                <td>
                                    @if ($payment->member)
                                        <a href="{{ route('members.show', $payment->member) }}" class="text-dark">
                                            {{ $payment->member->full_name }}
                                        </a>
                                        <div class="text-muted small">{{ $payment->member->member_code }}</div>
                                    @else
                                        <span class="text-muted">No member</span>
                                    @endif
                                </td>
                                <td class="small">{{ $types[$payment->payment_type] ?? ucfirst($payment->payment_type) }}</td>
                                <td>
                                    <div class="fw-semibold">{{ config('gym.currency_symbol') }}{{ number_format($payment->total, 0) }}</div>
                                    @if ((float) $payment->discount > 0 || (float) $payment->tax > 0)
                                        <div class="text-muted small">Base {{ number_format($payment->amount, 0) }}</div>
                                    @endif
                                </td>
                                <td class="small">{{ $methods[$payment->payment_method] ?? $payment->payment_method }}</td>
                                <td class="small">{{ $payment->payment_date?->format('d M Y') ?? '-' }}</td>
                                <td>
                                    @if ($payment->status === 'paid')
                                        <span class="badge-soft badge-soft-success">Paid</span>
                                    @elseif ($payment->status === 'pending')
                                        <span class="badge-soft badge-soft-warning">Pending</span>
                                    @elseif ($payment->status === 'overdue')
                                        <span class="badge-soft badge-soft-danger">Overdue</span>
                                    @elseif ($payment->status === 'partial')
                                        <span class="badge-soft badge-soft-warning">Partial</span>
                                    @else
                                        <span class="badge-soft badge-soft-muted">Cancelled</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('payments.show', $payment) }}" class="btn btn-sm btn-light" title="View receipt">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        @can('permission', 'payments.update')
                                            @if (in_array($payment->status, ['pending', 'overdue', 'partial'], true))
                                                <form method="POST" action="{{ route('payments.paid', $payment) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn btn-sm btn-light text-success" title="Mark as paid">
                                                        <i class="bi bi-check2-circle"></i>
                                                    </button>
                                                </form>
                                            @endif
                                            <a href="{{ route('payments.edit', $payment) }}" class="btn btn-sm btn-light" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        @endcan
                                        @can('permission', 'payments.delete')
                                            <form method="POST" action="{{ route('payments.destroy', $payment) }}"
                                                  onsubmit="return confirm('Delete this payment?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-light text-danger" title="Delete">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">No payments found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $payments->links() }}
            </div>
        </div>
    </div>
@endsection
