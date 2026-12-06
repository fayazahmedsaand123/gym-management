@extends('layouts.app')

@section('title', 'Diet Plans')
@section('subtitle', 'Manage member meal plans and daily nutrition targets.')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Diet Plans</li>
@endsection

@section('actions')
    @can('permission', 'diet_plans.create')
        <a href="{{ route('diet-plans.create') }}" class="btn btn-accent btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Add Diet Plan
        </a>
    @endcan
@endsection

@section('content')
    <div class="row g-3 mb-3">
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-egg-fried"></i></span>
                    <span class="stat-label">Total plans</span>
                </div>
                <div class="stat-value">{{ number_format($stats['total']) }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-activity"></i></span>
                    <span class="stat-label">Active plans</span>
                </div>
                <div class="stat-value">{{ number_format($stats['active']) }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-people"></i></span>
                    <span class="stat-label">Members covered</span>
                </div>
                <div class="stat-value">{{ number_format($stats['members']) }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-fire"></i></span>
                    <span class="stat-label">Avg. calorie target</span>
                </div>
                <div class="stat-value">{{ number_format($stats['calories']) }}</div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-4">
            <form method="GET" action="{{ route('diet-plans.index') }}" class="row g-2 align-items-end mb-4">
                <div class="col-12 col-lg-4">
                    <label for="search" class="form-label">Search</label>
                    <input id="search" type="text" name="search" value="{{ $search }}" class="form-control"
                           placeholder="Plan, member, goal or trainer">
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
                <div class="col-6 col-lg-3">
                    <label for="trainer_id" class="form-label">Trainer</label>
                    <select id="trainer_id" name="trainer_id" class="form-select">
                        <option value="">All trainers</option>
                        @foreach ($trainers as $trainer)
                            <option value="{{ $trainer->id }}" @selected($trainerId === $trainer->id)>{{ $trainer->full_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-lg-3 d-flex gap-2">
                    <button type="submit" class="btn btn-dark-soft w-100" title="Filter">
                        <i class="bi bi-funnel"></i>
                    </button>
                    <a href="{{ route('diet-plans.index') }}" class="btn btn-light" title="Reset">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-clean align-middle">
                    <thead>
                        <tr>
                            <th>Plan</th>
                            <th>Member</th>
                            <th>Trainer</th>
                            <th>Dates</th>
                            <th>Calories</th>
                            <th>Meals</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($plans as $plan)
                            <tr>
                                <td>
                                    <a href="{{ route('diet-plans.show', $plan) }}" class="fw-semibold text-dark">{{ $plan->name }}</a>
                                    <div class="text-muted small">{{ $plan->goal ?: 'No goal specified' }}</div>
                                </td>
                                <td class="small">
                                    @if ($plan->member)
                                        <a href="{{ route('members.show', $plan->member) }}" class="text-dark">
                                            {{ $plan->member->full_name }}
                                        </a>
                                        <div class="text-muted">{{ $plan->member->member_code }}</div>
                                    @else
                                        <span class="text-muted">Deleted member</span>
                                    @endif
                                </td>
                                <td class="small">{{ $plan->trainer?->full_name ?? '-' }}</td>
                                <td class="small">
                                    {{ $plan->start_date?->format('d M Y') ?? '-' }}
                                    <i class="bi bi-arrow-right mx-1"></i>
                                    {{ $plan->end_date?->format('d M Y') ?? 'Open' }}
                                </td>
                                <td class="small">{{ $plan->calories_target ? number_format($plan->calories_target) : '-' }}</td>
                                <td class="small">{{ $plan->meals_count }}</td>
                                <td>
                                    @if ($plan->status === 'active')
                                        <span class="badge-soft badge-soft-success">Active</span>
                                    @elseif ($plan->status === 'completed')
                                        <span class="badge-soft badge-soft-muted">Completed</span>
                                    @else
                                        <span class="badge-soft badge-soft-danger">Cancelled</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('diet-plans.show', $plan) }}" class="btn btn-sm btn-light" title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        @can('permission', 'diet_plans.update')
                                            <a href="{{ route('diet-plans.edit', $plan) }}" class="btn btn-sm btn-light" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        @endcan
                                        @can('permission', 'diet_plans.delete')
                                            <form method="POST" action="{{ route('diet-plans.destroy', $plan) }}"
                                                  onsubmit="return confirm('Delete this diet plan and its meals?');">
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
                                <td colspan="8" class="text-center text-muted py-4">No diet plans found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $plans->links() }}
            </div>
        </div>
    </div>
@endsection
