@extends('layouts.app')

@section('title', $package->name)
@section('subtitle', 'Training package details and member assignments.')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('training-packages.index') }}">Training Packages</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ $package->name }}</li>
@endsection

@section('actions')
    @can('permission', 'training_packages.update')
        <a href="{{ route('training-packages.edit', $package) }}" class="btn btn-accent btn-sm">
            <i class="bi bi-pencil me-1"></i> Edit Package
        </a>
    @endcan
@endsection

@section('content')
    <div class="card mb-3">
        <div class="card-body p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <h2 class="hero-title mb-0">{{ $package->name }}</h2>
                        @if ($package->is_active)
                            <span class="badge-soft badge-soft-success">Active</span>
                        @else
                            <span class="badge-soft badge-soft-muted">Inactive</span>
                        @endif
                    </div>
                    <div class="text-muted small">
                        <span class="me-3"><i class="bi bi-person-badge me-1"></i>{{ $package->trainer?->full_name ?? 'No trainer assigned' }}</span>
                        <span class="me-3"><i class="bi bi-calendar3 me-1"></i>{{ $package->duration_days }} days</span>
                        <span><i class="bi bi-check2-square me-1"></i>{{ $package->sessions_count }} sessions</span>
                    </div>
                    @if ($package->description)
                        <p class="text-muted small mt-2 mb-0" style="max-width: 560px;">{{ $package->description }}</p>
                    @endif
                </div>

                <div class="text-end">
                    <div class="plan-price mb-0">
                        {{ config('gym.currency_symbol') }}{{ number_format($package->price, 0) }}
                    </div>
                    <div class="text-muted small">per package</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-people"></i></span>
                    <span class="stat-label">Active members</span>
                </div>
                <div class="stat-value">{{ number_format($stats['active_members']) }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-receipt"></i></span>
                    <span class="stat-label">Packages sold</span>
                </div>
                <div class="stat-value">{{ number_format($stats['total_sold']) }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-cash-stack"></i></span>
                    <span class="stat-label">Revenue</span>
                </div>
                <div class="stat-value">{{ config('gym.currency_symbol') }}{{ number_format($stats['revenue'], 0) }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-check2-square"></i></span>
                    <span class="stat-label">Sessions used</span>
                </div>
                <div class="stat-value">{{ number_format($stats['sessions_used']) }}</div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-4">
            <h3 class="chart-title mb-3">Member assignments</h3>
            <div class="table-responsive">
                <table class="table table-clean align-middle">
                    <thead>
                        <tr>
                            <th>Member</th>
                            <th>Start</th>
                            <th>End</th>
                            <th>Sessions</th>
                            <th>Price</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($package->assignments as $assignment)
                            <tr>
                                <td>
                                    @if ($assignment->member)
                                        <a href="{{ route('members.show', $assignment->member) }}" class="fw-semibold text-dark">
                                            {{ $assignment->member->full_name }}
                                        </a>
                                        <div class="text-muted small">{{ $assignment->member->member_code }}</div>
                                    @else
                                        <span class="text-muted">Deleted member</span>
                                    @endif
                                </td>
                                <td>{{ $assignment->start_date?->format('d M Y') ?? '-' }}</td>
                                <td>{{ $assignment->end_date?->format('d M Y') ?? '-' }}</td>
                                <td>
                                    <span class="fw-semibold">{{ $assignment->used_sessions }}</span>
                                    <span class="text-muted">/ {{ $assignment->total_sessions }}</span>
                                </td>
                                <td>{{ config('gym.currency_symbol') }}{{ number_format($assignment->price, 0) }}</td>
                                <td>
                                    @if ($assignment->status === 'active')
                                        <span class="badge-soft badge-soft-success">Active</span>
                                    @elseif ($assignment->status === 'completed')
                                        <span class="badge-soft badge-soft-muted">Completed</span>
                                    @else
                                        <span class="badge-soft badge-soft-danger">Cancelled</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">No members assigned to this package yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
