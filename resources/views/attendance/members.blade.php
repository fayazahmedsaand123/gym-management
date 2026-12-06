@extends('layouts.app')

@section('title', 'Member Attendance')
@section('subtitle', 'Daily member check-in roster and attendance history.')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('attendance.index') }}">Attendance</a></li>
    <li class="breadcrumb-item active" aria-current="page">Member Attendance</li>
@endsection

@section('actions')
    <a href="{{ route('attendance.index', ['date' => $date]) }}" class="btn btn-light btn-sm">
        <i class="bi bi-clipboard-check me-1"></i> All Attendance
    </a>
    @can('permission', 'attendance.create')
        <a href="{{ route('attendance.create', ['attendee_type' => 'member', 'date' => $date]) }}" class="btn btn-accent btn-sm">
            <i class="bi bi-person-check me-1"></i> Check In Member
        </a>
    @endcan
@endsection

@section('content')
    <div class="row g-3 mb-3">
        <div class="col-6 col-xl">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-people"></i></span>
                    <span class="stat-label">Active members</span>
                </div>
                <div class="stat-value">{{ number_format($stats['active_members']) }}</div>
            </div>
        </div>
        <div class="col-6 col-xl">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-box-arrow-in-right"></i></span>
                    <span class="stat-label">Checked in</span>
                </div>
                <div class="stat-value">{{ number_format($stats['checked_in']) }}</div>
            </div>
        </div>
        <div class="col-6 col-xl">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-box-arrow-right"></i></span>
                    <span class="stat-label">Checked out</span>
                </div>
                <div class="stat-value">{{ number_format($stats['checked_out']) }}</div>
            </div>
        </div>
        <div class="col-6 col-xl">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-clock-history"></i></span>
                    <span class="stat-label">Late arrivals</span>
                </div>
                <div class="stat-value">{{ number_format($stats['late']) }}</div>
            </div>
        </div>
        <div class="col-6 col-xl">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-person-dash"></i></span>
                    <span class="stat-label">Not checked in</span>
                </div>
                <div class="stat-value">{{ number_format($stats['not_checked_in']) }}</div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-4">
            <form method="GET" action="{{ route('attendance.members') }}" class="row g-2 align-items-end mb-4">
                <div class="col-12 col-lg-3">
                    <label for="date" class="form-label">Date</label>
                    <input id="date" type="date" name="date" value="{{ $date }}" class="form-control" required>
                </div>
                <div class="col-12 col-lg-4">
                    <label for="search" class="form-label">Search</label>
                    <input id="search" type="text" name="search" value="{{ $search }}" class="form-control"
                           placeholder="Member name, code, phone or email">
                </div>
                <div class="col-6 col-lg-3">
                    <label for="status" class="form-label">Status</label>
                    <select id="status" name="status" class="form-select">
                        <option value="">All members</option>
                        <option value="present" @selected($status === 'present')>Present</option>
                        <option value="late" @selected($status === 'late')>Late</option>
                        <option value="absent" @selected($status === 'absent')>Absent</option>
                        <option value="half_day" @selected($status === 'half_day')>Half day</option>
                        <option value="not_checked_in" @selected($status === 'not_checked_in')>Not checked in</option>
                    </select>
                </div>
                <div class="col-6 col-lg-2 d-flex gap-2">
                    <button type="submit" class="btn btn-dark-soft flex-fill" title="Filter">
                        <i class="bi bi-funnel"></i>
                    </button>
                    <a href="{{ route('attendance.members') }}" class="btn btn-light">Today</a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-clean align-middle">
                    <thead>
                        <tr>
                            <th>Member</th>
                            <th>Contact</th>
                            <th>Check in</th>
                            <th>Check out</th>
                            <th>Duration</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($members as $member)
                            @php($record = $member->attendance->first())
                            <tr>
                                <td>
                                    <a href="{{ route('members.show', $member) }}" class="fw-semibold text-dark">
                                        {{ $member->full_name }}
                                    </a>
                                    <div class="text-muted small">{{ $member->member_code }}</div>
                                </td>
                                <td class="small">
                                    <div>{{ $member->phone }}</div>
                                    <div class="text-muted">{{ $member->email ?: 'No email' }}</div>
                                </td>
                                <td class="small fw-semibold">
                                    {{ $record?->check_in?->format('h:i A') ?? '—' }}
                                </td>
                                <td class="small">{{ $record?->check_out?->format('h:i A') ?? '—' }}</td>
                                <td class="small text-muted">
                                    {{ $record?->duration_minutes !== null ? $record->duration_minutes.' min' : '—' }}
                                </td>
                                <td>
                                    @if (! $record)
                                        <span class="badge-soft badge-soft-muted">Not checked in</span>
                                    @elseif ($record->status === 'present')
                                        <span class="badge-soft badge-soft-success">Present</span>
                                    @elseif ($record->status === 'late')
                                        <span class="badge-soft badge-soft-warning">Late</span>
                                    @elseif ($record->status === 'absent')
                                        <span class="badge-soft badge-soft-danger">Absent</span>
                                    @else
                                        <span class="badge-soft badge-soft-muted">Half day</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        @can('permission', 'attendance.create')
                                            @if (! $record)
                                                <a href="{{ route('attendance.create', ['attendee_type' => 'member', 'member_id' => $member->id, 'date' => $date]) }}"
                                                   class="btn btn-sm btn-light" title="Check in">
                                                    <i class="bi bi-box-arrow-in-right"></i>
                                                </a>
                                            @endif
                                        @endcan
                                        @can('permission', 'attendance.update')
                                            @if ($record && ! $record->check_out)
                                                <form method="POST" action="{{ route('attendance.checkout', $record) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn btn-sm btn-light" title="Check out">
                                                        <i class="bi bi-box-arrow-right"></i>
                                                    </button>
                                                </form>
                                            @endif
                                            @if ($record)
                                                <a href="{{ route('attendance.edit', $record) }}" class="btn btn-sm btn-light" title="Edit attendance">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                            @endif
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">No members match the selected filters.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $members->links() }}
            </div>
        </div>
    </div>
@endsection
