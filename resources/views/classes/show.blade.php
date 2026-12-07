@extends('layouts.app')

@section('title', $gymClass->name)
@section('subtitle', 'Class details, weekly sessions and bookings.')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('classes.index') }}">Gym Classes</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ $gymClass->name }}</li>
@endsection

@section('actions')
    @can('permission', 'classes.update')
        <a href="{{ route('classes.edit', $gymClass) }}" class="btn btn-accent btn-sm">
            <i class="bi bi-pencil me-1"></i> Edit Class
        </a>
    @endcan
    @can('permission', 'bookings.create')
        <a href="{{ route('bookings.create') }}" class="btn btn-light btn-sm">
            <i class="bi bi-calendar-plus me-1"></i> New Booking
        </a>
    @endcan
@endsection

@section('content')
    <div class="card mb-3 overflow-hidden">
        <div class="media-banner">
            <img src="{{ $gymClass->image_url ?: 'https://images.unsplash.com/photo-1518611012118-696072aa579a?w=1400' }}" alt="{{ $gymClass->name }}">
        </div>
        <div class="card-body p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                <div>
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                        <h2 class="hero-title mb-0">{{ $gymClass->name }}</h2>
                        <span class="badge-soft badge-soft-muted">{{ $gymClass->class_type }}</span>
                        @if ($gymClass->is_active)
                            <span class="badge-soft badge-soft-success">Active</span>
                        @else
                            <span class="badge-soft badge-soft-muted">Inactive</span>
                        @endif
                    </div>
                    <div class="text-muted small">
                        <span class="me-3"><i class="bi bi-person-badge me-1"></i>{{ $gymClass->trainer?->full_name ?? 'No trainer assigned' }}</span>
                        <span class="me-3"><i class="bi bi-geo-alt me-1"></i>{{ $gymClass->room ?: 'No room set' }}</span>
                        <span class="me-3"><i class="bi bi-clock me-1"></i>{{ $gymClass->duration_minutes }} minutes</span>
                        <span><i class="bi bi-cash me-1"></i>{{ config('gym.currency_symbol') }}{{ number_format($gymClass->price, 0) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-calendar2-week"></i></span>
                    <span class="stat-label">Weekly sessions</span>
                </div>
                <div class="stat-value">{{ number_format($stats['weekly_sessions']) }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-people"></i></span>
                    <span class="stat-label">Active bookings</span>
                </div>
                <div class="stat-value">{{ number_format($stats['active_bookings']) }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-calendar-check"></i></span>
                    <span class="stat-label">Attended</span>
                </div>
                <div class="stat-value">{{ number_format($stats['attended']) }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-person-lines-fill"></i></span>
                    <span class="stat-label">Session capacity</span>
                </div>
                <div class="stat-value">{{ number_format($stats['capacity']) }}</div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-12 col-xl-4">
            <div class="card h-100">
                <div class="card-body p-4">
                    <h3 class="chart-title mb-3">Class details</h3>
                    <div class="detail-list">
                        <div class="detail-row"><span>Class type</span><strong>{{ $gymClass->class_type }}</strong></div>
                        <div class="detail-row"><span>Trainer</span><strong>{{ $gymClass->trainer?->full_name ?? '-' }}</strong></div>
                        <div class="detail-row"><span>Room</span><strong>{{ $gymClass->room ?: '-' }}</strong></div>
                        <div class="detail-row"><span>Capacity</span><strong>{{ $gymClass->capacity }} members</strong></div>
                        <div class="detail-row"><span>Duration</span><strong>{{ $gymClass->duration_minutes }} minutes</strong></div>
                        <div class="detail-row"><span>Drop-in price</span><strong>{{ config('gym.currency_symbol') }}{{ number_format($gymClass->price, 0) }}</strong></div>
                    </div>

                    @if ($gymClass->description)
                        <div class="mt-3">
                            <div class="small text-muted text-uppercase fw-semibold mb-1">Description</div>
                            <p class="mb-0 small">{{ $gymClass->description }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-8">
            <div class="card h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h3 class="chart-title mb-0">Weekly sessions</h3>
                            <p class="chart-subtitle">Recurring schedule for this class.</p>
                        </div>
                        @can('permission', 'classes.update')
                            <button class="btn btn-light btn-sm" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#add-schedule-form" aria-expanded="false">
                                <i class="bi bi-plus-lg me-1"></i> Add Session
                            </button>
                        @endcan
                    </div>

                    @can('permission', 'classes.update')
                        <div class="collapse mb-3" id="add-schedule-form">
                            <div class="summary-box">
                                <form method="POST" action="{{ route('classes.schedules.store', $gymClass) }}">
                                    @csrf
                                    <div class="row g-2 align-items-end">
                                        <div class="col-md-4">
                                            <label for="day_of_week" class="form-label">Day</label>
                                            <select id="day_of_week" name="day_of_week" class="form-select form-select-sm" required>
                                                @foreach (\App\Models\ClassSchedule::DAYS as $value => $label)
                                                    <option value="{{ $value }}" @selected((int) old('day_of_week') === $value)>{{ $label }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label for="start_time" class="form-label">Start time</label>
                                            <input id="start_time" type="time" name="start_time" value="{{ old('start_time') }}"
                                                   class="form-control form-control-sm" required>
                                        </div>
                                        <div class="col-md-3">
                                            <label for="end_time" class="form-label">End time</label>
                                            <input id="end_time" type="time" name="end_time" value="{{ old('end_time') }}"
                                                   class="form-control form-control-sm" required>
                                        </div>
                                        <div class="col-md-2">
                                            <button type="submit" class="btn btn-accent btn-sm w-100">Add</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endcan

                    <div class="table-responsive">
                        <table class="table table-clean align-middle">
                            <thead>
                                <tr>
                                    <th>Day</th>
                                    <th>Time</th>
                                    <th>Bookings</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($gymClass->schedules as $schedule)
                                    <tr>
                                        <td class="fw-semibold">{{ $schedule->day_name }}</td>
                                        <td>
                                            {{ date('h:i A', strtotime($schedule->start_time)) }}
                                            <span class="text-muted">-</span>
                                            {{ date('h:i A', strtotime($schedule->end_time)) }}
                                        </td>
                                        <td>
                                            <span class="fw-semibold">{{ $schedule->active_bookings_count }}</span>
                                            <span class="text-muted">/ {{ $gymClass->capacity }}</span>
                                        </td>
                                        <td class="text-end">
                                            <div class="d-inline-flex gap-1">
                                                @can('permission', 'bookings.create')
                                                    <a href="{{ route('bookings.create', ['schedule_id' => $schedule->id]) }}"
                                                       class="btn btn-sm btn-light" title="Book member">
                                                        <i class="bi bi-calendar-plus"></i>
                                                    </a>
                                                @endcan
                                                @can('permission', 'classes.update')
                                                    <button type="button" class="btn btn-sm btn-light" title="Edit session"
                                                            data-bs-toggle="modal" data-bs-target="#edit-schedule-{{ $schedule->id }}">
                                                        <i class="bi bi-pencil"></i>
                                                    </button>
                                                    <form method="POST" action="{{ route('classes.schedules.destroy', [$gymClass, $schedule]) }}"
                                                          onsubmit="return confirm('Remove this session?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-light text-danger" title="Remove session">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                @endcan
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">
                                            No weekly sessions yet. Add a session so members can book this class.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @can('permission', 'classes.update')
        @foreach ($gymClass->schedules as $schedule)
            <div class="modal fade" id="edit-schedule-{{ $schedule->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <form method="POST" action="{{ route('classes.schedules.update', [$gymClass, $schedule]) }}">
                            @csrf
                            @method('PUT')
                            <div class="modal-header">
                                <h5 class="modal-title">Edit {{ $schedule->day_name }} session</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label class="form-label">Day</label>
                                        <select name="day_of_week" class="form-select" required>
                                            @foreach (\App\Models\ClassSchedule::DAYS as $value => $label)
                                                <option value="{{ $value }}" @selected($schedule->day_of_week === $value)>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label">Start time</label>
                                        <input type="time" name="start_time" value="{{ substr($schedule->start_time, 0, 5) }}"
                                               class="form-control" required>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label">End time</label>
                                        <input type="time" name="end_time" value="{{ substr($schedule->end_time, 0, 5) }}"
                                               class="form-control" required>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-accent">Save Session</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    @endcan

    <div class="card">
        <div class="card-body p-4">
            <h3 class="chart-title mb-3">Recent bookings</h3>
            <div class="table-responsive">
                <table class="table table-clean align-middle">
                    <thead>
                        <tr>
                            <th>Member</th>
                            <th>Session</th>
                            <th>Booked at</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($gymClass->bookings as $booking)
                            <tr>
                                <td>
                                    @if ($booking->member)
                                        <a href="{{ route('members.show', $booking->member) }}" class="fw-semibold text-dark">
                                            {{ $booking->member->full_name }}
                                        </a>
                                        <div class="text-muted small">{{ $booking->member->member_code }}</div>
                                    @else
                                        <span class="text-muted">Deleted member</span>
                                    @endif
                                </td>
                                <td class="small">
                                    {{ $booking->schedule?->day_name }}
                                    {{ $booking->schedule ? date('h:i A', strtotime($booking->schedule->start_time)) : '' }}
                                </td>
                                <td class="text-muted small">{{ $booking->booked_at?->format('d M Y, h:i A') ?? '-' }}</td>
                                <td>
                                    @if ($booking->status === 'attended')
                                        <span class="badge-soft badge-soft-success">Attended</span>
                                    @elseif ($booking->status === 'booked')
                                        <span class="badge-soft badge-soft-success">Booked</span>
                                    @elseif ($booking->status === 'waitlisted')
                                        <span class="badge-soft badge-soft-warning">Waitlisted</span>
                                    @elseif ($booking->status === 'no_show')
                                        <span class="badge-soft badge-soft-danger">No show</span>
                                    @else
                                        <span class="badge-soft badge-soft-muted">Cancelled</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">No bookings for this class yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
