@extends('layouts.app')

@section('title', $plan->name)
@section('subtitle', 'Membership plan details and member activity.')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('membership-plans.index') }}">Membership Plans</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ $plan->name }}</li>
@endsection

@section('actions')
    @can('permission', 'membership_plans.update')
        <a href="{{ route('membership-plans.edit', $plan) }}" class="btn btn-accent btn-sm">
            <i class="bi bi-pencil me-1"></i> Edit Plan
        </a>
    @endcan
@endsection

@section('content')
    <div class="card mb-3 overflow-hidden">
        <div class="media-banner" style="height: 180px;">
            <img src="https://images.unsplash.com/photo-1540497077202-7c8a3999166f?w=1400" alt="{{ $plan->name }}">
        </div>
        <div class="card-body p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <h2 class="hero-title mb-0">{{ $plan->name }}</h2>
                        @if ($plan->is_active)
                            <span class="badge-soft badge-soft-success">Active</span>
                        @else
                            <span class="badge-soft badge-soft-muted">Inactive</span>
                        @endif
                    </div>
                    <div class="text-muted small">{{ $plan->duration_days }} days access</div>
                    @if ($plan->description)
                        <p class="text-muted small mt-2 mb-0" style="max-width: 560px;">{{ $plan->description }}</p>
                    @endif
                </div>

                <div class="text-end">
                    <div class="plan-price mb-0">
                        {{ config('gym.currency_symbol') }}{{ number_format($plan->price, 0) }}
                    </div>
                    <div class="text-muted small">per membership</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-12 col-md-4">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-people"></i></span>
                    <span class="stat-label">Active members</span>
                </div>
                <div class="stat-value">{{ number_format($stats['active_members']) }}</div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-receipt"></i></span>
                    <span class="stat-label">Memberships sold</span>
                </div>
                <div class="stat-value">{{ number_format($stats['total_members']) }}</div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-cash-stack"></i></span>
                    <span class="stat-label">Revenue</span>
                </div>
                <div class="stat-value">{{ config('gym.currency_symbol') }}{{ number_format($stats['revenue'], 0) }}</div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-12 col-xl-4">
            <div class="card h-100">
                <div class="card-body p-4">
                    <h3 class="chart-title mb-3">Plan benefits</h3>
                    @if (! empty($plan->features))
                        <ul class="plan-features">
                            @foreach ($plan->features as $feature)
                                <li><i class="bi bi-check2-circle"></i>{{ $feature }}</li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-muted small mb-0">No features listed for this plan.</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-8">
            <div class="card h-100">
                <div class="card-body p-4">
                    <h3 class="chart-title mb-3">Recent memberships</h3>
                    <div class="table-responsive">
                        <table class="table table-clean align-middle">
                            <thead>
                                <tr>
                                    <th>Member</th>
                                    <th>Start</th>
                                    <th>End</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($plan->memberships as $membership)
                                    <tr>
                                        <td>
                                            @if ($membership->member)
                                                <a href="{{ route('members.show', $membership->member) }}" class="fw-semibold text-dark">
                                                    {{ $membership->member->full_name }}
                                                </a>
                                                <div class="text-muted small">{{ $membership->member->member_code }}</div>
                                            @else
                                                <span class="text-muted">Deleted member</span>
                                            @endif
                                        </td>
                                        <td>{{ $membership->start_date->format('d M Y') }}</td>
                                        <td>{{ $membership->end_date->format('d M Y') }}</td>
                                        <td>
                                            @if ($membership->isActive())
                                                <span class="badge-soft badge-soft-success">Active</span>
                                            @elseif ($membership->status === 'cancelled')
                                                <span class="badge-soft badge-soft-danger">Cancelled</span>
                                            @elseif ($membership->status === 'pending')
                                                <span class="badge-soft badge-soft-warning">Pending</span>
                                            @else
                                                <span class="badge-soft badge-soft-muted">Expired</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">No memberships for this plan yet.</td>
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
