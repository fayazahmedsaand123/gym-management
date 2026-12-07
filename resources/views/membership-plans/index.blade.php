@extends('layouts.app')

@section('title', 'Membership Plans')
@section('subtitle', 'Define pricing, duration and benefits for each plan.')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Membership Plans</li>
@endsection

@section('actions')
    @can('permission', 'membership_plans.create')
        <a href="{{ route('membership-plans.create') }}" class="btn btn-accent btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Add Plan
        </a>
    @endcan
@endsection

@section('content')
    <x-module-hero
        image="https://images.unsplash.com/photo-1540497077202-7c8a3999166f?w=1400"
        eyebrow="Membership growth"
        title="Plans built to fit every goal."
        text="Pricing, benefits and revenue at a glance."
    />

    <div class="row g-3">
        @forelse ($plans as $plan)
            <div class="col-12 col-md-6 col-xxl-4">
                <div class="card plan-card h-100">
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h2 class="plan-name mb-1">{{ $plan->name }}</h2>
                                <div class="text-muted small">{{ $plan->duration_days }} days access</div>
                            </div>
                            @if ($plan->is_active)
                                <span class="badge-soft badge-soft-success">Active</span>
                            @else
                                <span class="badge-soft badge-soft-muted">Inactive</span>
                            @endif
                        </div>

                        <div class="plan-price">
                            {{ config('gym.currency_symbol') }}{{ number_format($plan->price, 0) }}
                            <span class="plan-price-suffix">/ {{ $plan->duration_days }} days</span>
                        </div>

                        @if ($plan->description)
                            <p class="text-muted small mb-3">{{ Str::limit($plan->description, 110) }}</p>
                        @endif

                        @if (! empty($plan->features))
                            <ul class="plan-features">
                                @foreach (array_slice($plan->features, 0, 4) as $feature)
                                    <li><i class="bi bi-check2-circle"></i>{{ $feature }}</li>
                                @endforeach
                            </ul>
                        @endif

                        <div class="plan-metrics mt-auto">
                            <div>
                                <span class="plan-metric-value">{{ $plan->active_members_count }}</span>
                                <span class="plan-metric-label">Active members</span>
                            </div>
                            <div>
                                <span class="plan-metric-value">{{ $plan->total_members_count }}</span>
                                <span class="plan-metric-label">Total sold</span>
                            </div>
                            <div>
                                <span class="plan-metric-value">{{ config('gym.currency_symbol') }}{{ number_format($plan->revenue ?? 0, 0) }}</span>
                                <span class="plan-metric-label">Revenue</span>
                            </div>
                        </div>

                        <div class="d-flex gap-2 mt-3">
                            <a href="{{ route('membership-plans.show', $plan) }}" class="btn btn-light btn-sm flex-fill">
                                <i class="bi bi-eye me-1"></i> View
                            </a>
                            @can('permission', 'membership_plans.update')
                                <a href="{{ route('membership-plans.edit', $plan) }}" class="btn btn-light btn-sm" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                            @endcan
                            @can('permission', 'membership_plans.delete')
                                <form method="POST" action="{{ route('membership-plans.destroy', $plan) }}"
                                      onsubmit="return confirm('Delete this membership plan?');">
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
                            <i class="bi bi-card-checklist"></i>
                            <p>No membership plans yet. Create your first plan to start registering members.</p>
                        </div>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    @if ($plans->hasPages())
        <div class="mt-3">
            {{ $plans->links() }}
        </div>
    @endif
@endsection
