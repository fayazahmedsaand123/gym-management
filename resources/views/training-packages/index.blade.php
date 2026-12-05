@extends('layouts.app')

@section('title', 'Training Packages')
@section('subtitle', 'Create personal training packages and assign them to members.')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Training Packages</li>
@endsection

@section('actions')
    @can('permission', 'training_packages.create')
        <a href="{{ route('training-packages.create') }}" class="btn btn-accent btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Add Package
        </a>
    @endcan
@endsection

@section('content')
    <div class="card mb-3">
        <div class="card-body p-4">
            <form method="GET" action="{{ route('training-packages.index') }}" class="row g-2 align-items-end">
                <div class="col-12 col-lg-4">
                    <label for="search" class="form-label">Search</label>
                    <input id="search" type="text" name="search" value="{{ $search }}" class="form-control"
                           placeholder="Package name or description">
                </div>
                <div class="col-6 col-lg-3">
                    <label for="trainer_id" class="form-label">Trainer</label>
                    <select id="trainer_id" name="trainer_id" class="form-select">
                        <option value="">All trainers</option>
                        @foreach ($trainers as $trainer)
                            <option value="{{ $trainer->id }}" @selected($trainerId === $trainer->id)>{{ $trainer->full_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-lg-2">
                    <label for="status" class="form-label">Status</label>
                    <select id="status" name="status" class="form-select">
                        <option value="">All statuses</option>
                        <option value="active" @selected($status === 'active')>Active</option>
                        <option value="inactive" @selected($status === 'inactive')>Inactive</option>
                    </select>
                </div>
                <div class="col-6 col-lg-2">
                    <button type="submit" class="btn btn-dark-soft w-100">
                        <i class="bi bi-funnel me-1"></i> Filter
                    </button>
                </div>
                <div class="col-6 col-lg-1">
                    <a href="{{ route('training-packages.index') }}" class="btn btn-light w-100">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="row g-3">
        @forelse ($packages as $package)
            <div class="col-12 col-md-6 col-xxl-4">
                <div class="card plan-card h-100">
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h2 class="plan-name mb-1">{{ $package->name }}</h2>
                                <div class="text-muted small">
                                    <i class="bi bi-person-badge me-1"></i>{{ $package->trainer?->full_name ?? 'No trainer assigned' }}
                                </div>
                            </div>
                            @if ($package->is_active)
                                <span class="badge-soft badge-soft-success">Active</span>
                            @else
                                <span class="badge-soft badge-soft-muted">Inactive</span>
                            @endif
                        </div>

                        <div class="plan-price">
                            {{ config('gym.currency_symbol') }}{{ number_format($package->price, 0) }}
                            <span class="plan-price-suffix">/ {{ $package->sessions_count }} sessions</span>
                        </div>

                        @if ($package->description)
                            <p class="text-muted small mb-3">{{ Str::limit($package->description, 110) }}</p>
                        @endif

                        <div class="d-flex flex-wrap gap-2 mb-3">
                            <span class="badge-soft badge-soft-muted">{{ $package->duration_days }} days</span>
                            <span class="badge-soft badge-soft-muted">{{ $package->sessions_count }} sessions</span>
                        </div>

                        <div class="plan-metrics mt-auto">
                            <div>
                                <span class="plan-metric-value">{{ $package->active_members_count }}</span>
                                <span class="plan-metric-label">Active members</span>
                            </div>
                            <div>
                                <span class="plan-metric-value">{{ $package->total_sold_count }}</span>
                                <span class="plan-metric-label">Total sold</span>
                            </div>
                            <div>
                                <span class="plan-metric-value">{{ config('gym.currency_symbol') }}{{ number_format($package->revenue ?? 0, 0) }}</span>
                                <span class="plan-metric-label">Revenue</span>
                            </div>
                        </div>

                        <div class="d-flex gap-2 mt-3">
                            <a href="{{ route('training-packages.show', $package) }}" class="btn btn-light btn-sm flex-fill">
                                <i class="bi bi-eye me-1"></i> View
                            </a>
                            @can('permission', 'training_packages.update')
                                <a href="{{ route('training-packages.edit', $package) }}" class="btn btn-light btn-sm" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                            @endcan
                            @can('permission', 'training_packages.delete')
                                <form method="POST" action="{{ route('training-packages.destroy', $package) }}"
                                      onsubmit="return confirm('Delete this training package?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-light btn-sm text-danger" title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            @endcan
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card">
                    <div class="card-body p-4">
                        <div class="empty-state">
                            <i class="bi bi-box-seam"></i>
                            <p>No training packages found. Create your first package to start selling personal training.</p>
                        </div>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    @if ($packages->hasPages())
        <div class="mt-3">
            {{ $packages->links() }}
        </div>
    @endif
@endsection
