@extends('layouts.app')

@section('title', 'Weekly Class Schedule')
@section('subtitle', 'View all recurring class sessions across the week.')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('classes.index') }}">Gym Classes</a></li>
    <li class="breadcrumb-item active" aria-current="page">Weekly Schedule</li>
@endsection

@section('actions')
    <a href="{{ route('classes.index') }}" class="btn btn-light btn-sm">
        <i class="bi bi-arrow-left me-1"></i> All Classes
    </a>
    @can('permission', 'classes.create')
        <a href="{{ route('classes.create') }}" class="btn btn-accent btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Add Class
        </a>
    @endcan
@endsection

@section('content')
    <div class="schedule-board">
        <div class="schedule-grid">
            @foreach ($days as $dayNumber => $dayName)
                <div class="schedule-day">
                    <div class="schedule-day-title">{{ $dayName }}</div>

                    @forelse ($schedules->get($dayNumber, collect()) as $schedule)
                        <div class="schedule-item">
                            <div class="d-flex justify-content-between align-items-start gap-2">
                                <a href="{{ route('classes.show', $schedule->gymClass) }}" class="schedule-class-name">
                                    {{ $schedule->gymClass->name }}
                                </a>
                                <span class="badge-soft badge-soft-muted">{{ $schedule->gymClass->class_type }}</span>
                            </div>
                            <div class="schedule-time">
                                <i class="bi bi-clock me-1"></i>
                                {{ date('h:i A', strtotime($schedule->start_time)) }} - {{ date('h:i A', strtotime($schedule->end_time)) }}
                            </div>
                            <div class="schedule-meta">
                                <span><i class="bi bi-person-badge me-1"></i>{{ $schedule->gymClass->trainer?->full_name ?? 'Unassigned' }}</span>
                                <span><i class="bi bi-people me-1"></i>{{ $schedule->active_bookings_count }}/{{ $schedule->gymClass->capacity }}</span>
                            </div>
                            @can('permission', 'bookings.create')
                                <a href="{{ route('bookings.create', ['schedule_id' => $schedule->id]) }}"
                                   class="btn btn-light btn-sm w-100 mt-2">
                                    <i class="bi bi-calendar-plus me-1"></i> Book
                                </a>
                            @endcan
                        </div>
                    @empty
                        <div class="schedule-empty">No sessions</div>
                    @endforelse
                </div>
            @endforeach
        </div>
    </div>
@endsection
