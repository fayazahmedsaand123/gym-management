@extends('layouts.app')

@section('title', 'Payment '.$payment->payment_code)
@section('subtitle', 'Payment receipt and transaction details.')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('payments.index') }}">Payments</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ $payment->payment_code }}</li>
@endsection

@section('actions')
    <button type="button" class="btn btn-light btn-sm" onclick="window.print()">
        <i class="bi bi-printer me-1"></i> Print
    </button>
    @can('permission', 'payments.update')
        @if (in_array($payment->status, ['pending', 'overdue', 'partial'], true))
            <form method="POST" action="{{ route('payments.paid', $payment) }}">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-accent btn-sm">
                    <i class="bi bi-check2-circle me-1"></i> Mark Paid
                </button>
            </form>
        @endif
        <a href="{{ route('payments.edit', $payment) }}" class="btn btn-light btn-sm">
            <i class="bi bi-pencil me-1"></i> Edit
        </a>
    @endcan
@endsection

@section('content')
    <div class="row g-3">
        <div class="col-12 col-xl-8">
            <div class="card">
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
                        <div>
                            <div class="text-uppercase text-muted small fw-semibold mb-1">Payment receipt</div>
                            <h2 class="hero-title mb-1">{{ $payment->payment_code }}</h2>
                            <div class="text-muted small">
                                {{ $payment->payment_date?->format('d M Y') ?? '-' }}
                                @if ($payment->reference)
                                    · Ref {{ $payment->reference }}
                                @endif
                            </div>
                        </div>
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
                    </div>

                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <div class="small text-muted text-uppercase fw-semibold mb-2">Billed to</div>
                            @if ($payment->member)
                                <div class="fw-semibold">
                                    <a href="{{ route('members.show', $payment->member) }}" class="text-dark">
                                        {{ $payment->member->full_name }}
                                    </a>
                                </div>
                                <div class="text-muted small">{{ $payment->member->member_code }}</div>
                                <div class="text-muted small">{{ $payment->member->phone }}</div>
                                @if ($payment->member->email)
                                    <div class="text-muted small">{{ $payment->member->email }}</div>
                                @endif
                            @else
                                <span class="text-muted">No member linked</span>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <div class="detail-list">
                                <div class="detail-row"><span>Payment type</span><strong>{{ \App\Models\Payment::TYPES[$payment->payment_type] ?? ucfirst($payment->payment_type) }}</strong></div>
                                <div class="detail-row"><span>Method</span><strong>{{ \App\Models\Payment::METHODS[$payment->payment_method] ?? $payment->payment_method }}</strong></div>
                                <div class="detail-row"><span>Due date</span><strong>{{ $payment->due_date?->format('d M Y') ?? '-' }}</strong></div>
                                <div class="detail-row"><span>Paid at</span><strong>{{ $payment->paid_at?->format('d M Y, h:i A') ?? '-' }}</strong></div>
                                <div class="detail-row"><span>Received by</span><strong>{{ $payment->receiver?->name ?? '-' }}</strong></div>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-clean align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Description</th>
                                    <th class="text-end">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <div class="fw-semibold">{{ \App\Models\Payment::TYPES[$payment->payment_type] ?? ucfirst($payment->payment_type) }} payment</div>
                                        @if ($payment->notes)
                                            <div class="text-muted small">{{ $payment->notes }}</div>
                                        @endif
                                    </td>
                                    <td class="text-end">{{ config('gym.currency_symbol') }}{{ number_format($payment->amount, 2) }}</td>
                                </tr>
                                <tr>
                                    <td class="text-end text-muted">Discount</td>
                                    <td class="text-end">- {{ config('gym.currency_symbol') }}{{ number_format($payment->discount, 2) }}</td>
                                </tr>
                                <tr>
                                    <td class="text-end text-muted">Tax</td>
                                    <td class="text-end">{{ config('gym.currency_symbol') }}{{ number_format($payment->tax, 2) }}</td>
                                </tr>
                                <tr>
                                    <td class="text-end fw-semibold">Total</td>
                                    <td class="text-end fw-bold fs-5">{{ config('gym.currency_symbol') }}{{ number_format($payment->total, 2) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-4">
            <div class="card">
                <div class="card-body p-4">
                    <h3 class="chart-title mb-3">Actions</h3>
                    <div class="d-grid gap-2">
                        <a href="{{ route('payments.index') }}" class="btn btn-light">
                            <i class="bi bi-list-ul me-1"></i> All Payments
                        </a>
                        @can('permission', 'payments.update')
                            <a href="{{ route('payments.edit', $payment) }}" class="btn btn-light">
                                <i class="bi bi-pencil me-1"></i> Edit Payment
                            </a>
                        @endcan
                        @can('permission', 'payments.delete')
                            <form method="POST" action="{{ route('payments.destroy', $payment) }}"
                                  onsubmit="return confirm('Delete this payment?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-light text-danger w-100">
                                    <i class="bi bi-trash me-1"></i> Delete Payment
                                </button>
                            </form>
                        @endcan
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
