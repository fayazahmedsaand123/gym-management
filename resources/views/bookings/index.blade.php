@extends('layouts.app')

@section('title', 'Class Bookings')
@section('subtitle', 'Manage class reservations, attendance and waitlists.')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('classes.index') }}">Gym Classes</a></li>
    <li class="breadcrumb-item active" aria-current="page">Class Bookings</li>
@endsection

@section('actions')
    @can('permission', 'bookings.create')
        <a href="{{ route('bookings.create') }}" class="btn btn-accent btn-sm">
            <i class="bi bi-calendar-plus me-1"></i> New Booking
        </a>
    @endcan
@endsection

@section('content')
    <div class="card">
        <div class="card-body p-4">
            <form method="GET" action="{{ route('bookings.index') }}" class="row g-2 align-items-end mb-4">
                <div class="col-12 col-lg-3">
                    <label for="search" class="form-label">Search</label>
                    <input id="search" type="text" name="search" value="{{ $search }}" class="form-control"
                           placeholder="Member name, code or class">
                </div>
                <div class="col-6 col-lg-2">
                    <label for="class_id" class="form-label">Class</label>
                    <select id="class_id" name="class_id" class="form-select">
                        <option value="">All classes</option>
                        @foreach ($classes as $gymClass)
                            <option value="{{ $gymClass->id }}" @selected($classId === $gymClass->id)>{{ $gymClass->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-lg-2">
                    <label for="day" class="form-label">Day</label>
                    <select id="day" name="day" class="form-select">
                        <option value="">All days</option>
                        @foreach ($days as $value => $label)
                            <option value="{{ $value }}" @selected($day === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-lg-2">
                    <label for="status" class="form-label">Status</label>
                    <select id="status" name="status" class="form-select">
                        <option value="">All statuses</option>
                        <option value="booked" @selected($status === 'booked')>Booked</option>
                        <option value="waitlisted" @selected($status === 'waitlisted')>Waitlisted</option>
                        <option value="attended" @selected($status === 'attended')>Attended</option>
                        <option value="no_show" @selected($status === 'no_show')>No show</option>
                        <option value="cancelled" @selected($status === 'cancelled')>Cancelled</option>
                    </select>
                </div>
                <div class="col-6 col-lg-1">
                    <button type="submit" class="btn btn-dark-soft w-100">
                        <i class="bi bi-funnel"></i>
                    </button>
                </div>
                <div class="col-12 col-lg-2">
                    <a href="{{ route('bookings.index') }}" class="btn btn-light w-100">Reset</a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-clean align-middle">
                    <thead>
                        <tr>
                            <th>Member</th>
                            <th>Class</th>
                            <th>Session</th>
                            <th>Booked at</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($bookings as $booking)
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
                                <td>
                                    @if ($booking->schedule?->gymClass)
                                        <a href="{{ route('classes.show', $booking->schedule->gymClass) }}" class="fw-semibold text-dark">
                                            {{ $booking->schedule->gymClass->name }}
                                        </a>
                                        <div class="text-muted small">{{ $booking->schedule->gymClass->class_type }}</div>
                                    @else
                                        <span class="text-muted">Deleted class</span>
                                    @endif
                                </td>
                                <td class="small">
                                    @if ($booking->schedule)
                                        <div class="fw-semibold">{{ $booking->schedule->day_name }}</div>
                                        <div class="text-muted">
                                            {{ date('h:i A', strtotime($booking->schedule->start_time)) }}
                                        </div>
                                    @else
                                        -
                                    @endif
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
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        @can('permission', 'bookings.update')
                                            @if (in_array($booking->status, ['booked', 'waitlisted'], true))
                                                <form method="POST" action="{{ route('bookings.status', $booking) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="attended">
                                                    <button type="submit" class="btn btn-sm btn-light" title="Mark attended">
                                                        <i class="bi bi-check2-circle"></i>
                                                    </button>
                                                </form>
                                                <form method="POST" action="{{ route('bookings.status', $booking) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="no_show">
                                                    <button type="submit" class="btn btn-sm btn-light text-warning" title="Mark no show">
                                                        <i class="bi bi-person-x"></i>
                                                    </button>
                                                </form>
                                                <form method="POST" action="{{ route('bookings.status', $booking) }}"
                                                      onsubmit="return confirm('Cancel this booking?');">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="cancelled">
                                                    <button type="submit" class="btn btn-sm btn-light text-danger" title="Cancel booking">
                                                        <i class="bi bi-x-circle"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        @endcan
                                        @can('permission', 'bookings.delete')
                                            <form method="POST" action="{{ route('bookings.destroy', $booking) }}"
                                                  onsubmit="return confirm('Delete this booking record?');">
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
                                <td colspan="6" class="text-center text-muted py-4">No class bookings found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $bookings->links() }}
            </div>
        </div>
    </div>
@endsection
