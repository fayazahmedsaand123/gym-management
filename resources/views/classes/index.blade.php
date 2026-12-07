@extends('layouts.app')

@section('title', 'Gym Classes')
@section('subtitle', 'Manage class types, weekly schedules and capacity.')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Gym Classes</li>
@endsection

@section('actions')
    <a href="{{ route('classes.schedule') }}" class="btn btn-light btn-sm">
        <i class="bi bi-calendar2-week me-1"></i> Weekly Schedule
    </a>
    @can('permission', 'classes.create')
        <a href="{{ route('classes.create') }}" class="btn btn-accent btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Add Class
        </a>
    @endcan
@endsection

@section('content')
    <x-module-hero
        image="https://images.unsplash.com/photo-1518611012118-696072aa579a?w=1400"
        eyebrow="Studio energy"
        title="Every class, one clear schedule."
        text="Group sessions, capacity and bookings without the clipboard chaos."
    />

    <div class="card">
        <div class="card-body p-4">
            <form method="GET" action="{{ route('classes.index') }}" class="row g-2 align-items-end mb-4">
                <div class="col-12 col-lg-3">
                    <label for="search" class="form-label">Search</label>
                    <input id="search" type="text" name="search" value="{{ $search }}" class="form-control"
                           placeholder="Name, type, room">
                </div>
                <div class="col-6 col-lg-2">
                    <label for="type" class="form-label">Type</label>
                    <select id="type" name="type" class="form-select">
                        <option value="">All types</option>
                        @foreach ($types as $classType)
                            <option value="{{ $classType }}" @selected($type === $classType)>{{ $classType }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-lg-2">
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
                <div class="col-6 col-lg-1">
                    <button type="submit" class="btn btn-dark-soft w-100">
                        <i class="bi bi-funnel"></i>
                    </button>
                </div>
                <div class="col-12 col-lg-2">
                    <a href="{{ route('classes.index') }}" class="btn btn-light w-100">Reset</a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-clean align-middle">
                    <thead>
                        <tr>
                            <th>Class</th>
                            <th>Trainer</th>
                            <th>Schedule</th>
                            <th>Capacity</th>
                            <th>Bookings</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($classes as $gymClass)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <span class="media-thumb">
                                            @if ($gymClass->image_url)
                                                <img src="{{ $gymClass->image_url }}" alt="{{ $gymClass->name }}">
                                            @else
                                                <i class="bi bi-calendar2-week"></i>
                                            @endif
                                        </span>
                                        <div>
                                            <a href="{{ route('classes.show', $gymClass) }}" class="fw-semibold text-dark">
                                                {{ $gymClass->name }}
                                            </a>
                                            <div class="text-muted small">
                                                {{ $gymClass->class_type }}
                                                @if ($gymClass->room)
                                                    &middot; {{ $gymClass->room }}
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $gymClass->trainer?->full_name ?? 'Unassigned' }}</td>
                                <td>
                                    <div class="small fw-semibold">{{ $gymClass->schedules_count }} sessions/week</div>
                                    <div class="text-muted small">{{ $gymClass->duration_minutes }} minutes</div>
                                </td>
                                <td>{{ $gymClass->capacity }}</td>
                                <td>
                                    <div class="small fw-semibold">{{ $gymClass->active_bookings_count }} active</div>
                                    <div class="text-muted small">{{ $gymClass->bookings_count }} total</div>
                                </td>
                                <td>
                                    @if ($gymClass->is_active)
                                        <span class="badge-soft badge-soft-success">Active</span>
                                    @else
                                        <span class="badge-soft badge-soft-muted">Inactive</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('classes.show', $gymClass) }}" class="btn btn-sm btn-light" title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        @can('permission', 'classes.update')
                                            <a href="{{ route('classes.edit', $gymClass) }}" class="btn btn-sm btn-light" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        @endcan
                                        @can('permission', 'classes.delete')
                                            <form method="POST" action="{{ route('classes.destroy', $gymClass) }}"
                                                  onsubmit="return confirm('Delete this class?');">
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
                                <td colspan="7" class="text-center text-muted py-4">No classes found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $classes->links() }}
            </div>
        </div>
    </div>
@endsection
