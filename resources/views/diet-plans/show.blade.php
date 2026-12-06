@extends('layouts.app')

@section('title', $dietPlan->name)
@section('subtitle', 'Diet plan details, nutrition targets and meal schedule.')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('diet-plans.index') }}">Diet Plans</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ $dietPlan->name }}</li>
@endsection

@section('actions')
    @can('permission', 'diet_plans.update')
        <button type="button" class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#add-meal">
            <i class="bi bi-plus-lg me-1"></i> Add Meal
        </button>
        <a href="{{ route('diet-plans.edit', $dietPlan) }}" class="btn btn-accent btn-sm">
            <i class="bi bi-pencil me-1"></i> Edit Plan
        </a>
    @endcan
    @can('permission', 'diet_plans.delete')
        <form method="POST" action="{{ route('diet-plans.destroy', $dietPlan) }}"
              onsubmit="return confirm('Delete this diet plan and its meals?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-light btn-sm text-danger">
                <i class="bi bi-trash me-1"></i> Delete
            </button>
        </form>
    @endcan
@endsection

@section('content')
    <div class="card mb-3">
        <div class="card-body p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <h2 class="hero-title mb-0">{{ $dietPlan->name }}</h2>
                        @if ($dietPlan->status === 'active')
                            <span class="badge-soft badge-soft-success">Active</span>
                        @elseif ($dietPlan->status === 'completed')
                            <span class="badge-soft badge-soft-muted">Completed</span>
                        @else
                            <span class="badge-soft badge-soft-danger">Cancelled</span>
                        @endif
                    </div>
                    <div class="text-muted small">
                        <span class="me-3">
                            <i class="bi bi-person me-1"></i>
                            @if ($dietPlan->member)
                                <a href="{{ route('members.show', $dietPlan->member) }}" class="text-muted">{{ $dietPlan->member->full_name }}</a>
                            @else
                                Deleted member
                            @endif
                        </span>
                        <span class="me-3"><i class="bi bi-person-badge me-1"></i>{{ $dietPlan->trainer?->full_name ?? 'No trainer assigned' }}</span>
                        <span><i class="bi bi-calendar3 me-1"></i>{{ $dietPlan->start_date?->format('d M Y') ?? '-' }} to {{ $dietPlan->end_date?->format('d M Y') ?? 'open' }}</span>
                    </div>
                    @if ($dietPlan->goal)
                        <div class="mt-2"><span class="badge-soft badge-soft-success">{{ $dietPlan->goal }}</span></div>
                    @endif
                    @if ($dietPlan->notes)
                        <p class="text-muted small mt-2 mb-0" style="max-width: 620px;">{{ $dietPlan->notes }}</p>
                    @endif
                </div>

                <div class="text-end">
                    <div class="plan-price mb-0">{{ number_format((int) $dietPlan->calories_target) }}</div>
                    <div class="text-muted small">kcal daily target</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-egg-fried"></i></span>
                    <span class="stat-label">Meals configured</span>
                </div>
                <div class="stat-value">{{ $stats['meals'] }} <span class="fs-6 text-muted">/ {{ $dietPlan->meals_per_day }}</span></div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-fire"></i></span>
                    <span class="stat-label">Meal calories</span>
                </div>
                <div class="stat-value">{{ number_format($stats['calories']) }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-sliders"></i></span>
                    <span class="stat-label">Protein / Carbs</span>
                </div>
                <div class="stat-value fs-5">{{ number_format($stats['protein'], 1) }}g / {{ number_format($stats['carbohydrate'], 1) }}g</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-droplet"></i></span>
                    <span class="stat-label">Fat total</span>
                </div>
                <div class="stat-value">{{ number_format($stats['fat'], 1) }}g</div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="chart-title mb-0">Meal schedule</h3>
                @can('permission', 'diet_plans.update')
                    <button type="button" class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#add-meal">
                        <i class="bi bi-plus-lg me-1"></i> Add Meal
                    </button>
                @endcan
            </div>

            <div class="table-responsive">
                <table class="table table-clean align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Meal</th>
                            <th>Description</th>
                            <th>Calories</th>
                            <th>Macros</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($dietPlan->meals as $meal)
                            <tr>
                                <td class="small">{{ $meal->sort_order }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $meal->meal_name }}</div>
                                    <div class="text-muted small">
                                        {{ $meal->meal_time ? \Illuminate\Support\Carbon::parse($meal->meal_time)->format('H:i') : 'No time set' }}
                                    </div>
                                </td>
                                <td class="small text-muted">{{ \Illuminate\Support\Str::limit($meal->description, 90) ?: '-' }}</td>
                                <td class="small">{{ $meal->calories ? number_format($meal->calories) : '-' }}</td>
                                <td class="small">
                                    P {{ number_format((float) $meal->protein, 1) }}g
                                    &middot; C {{ number_format((float) $meal->carbohydrate, 1) }}g
                                    &middot; F {{ number_format((float) $meal->fat, 1) }}g
                                </td>
                                <td class="text-end">
                                    @can('permission', 'diet_plans.update')
                                        <div class="d-inline-flex gap-1">
                                            <button type="button" class="btn btn-sm btn-light" title="Edit"
                                                    data-bs-toggle="modal" data-bs-target="#edit-meal-{{ $meal->id }}">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <form method="POST" action="{{ route('diet-plans.meals.destroy', [$dietPlan, $meal]) }}"
                                                  onsubmit="return confirm('Remove this meal?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-light text-danger" title="Delete">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">No meals configured for this plan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @can('permission', 'diet_plans.update')
        <div class="modal fade" id="add-meal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <form method="POST" action="{{ route('diet-plans.meals.store', $dietPlan) }}">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title">Add meal</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            @include('diet-plans._meal_form', ['meal' => null])
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-accent">Add Meal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        @foreach ($dietPlan->meals as $meal)
            <div class="modal fade" id="edit-meal-{{ $meal->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">
                        <form method="POST" action="{{ route('diet-plans.meals.update', [$dietPlan, $meal]) }}">
                            @csrf
                            @method('PUT')
                            <div class="modal-header">
                                <h5 class="modal-title">Edit meal</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                @include('diet-plans._meal_form', ['meal' => $meal])
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-accent">Save Changes</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    @endcan
@endsection
