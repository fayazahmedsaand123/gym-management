@extends('layouts.app')

@section('title', 'Attendance')
@section('subtitle', 'Track daily check-ins and check-outs for members, trainers and staff.')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Attendance</li>
@endsection

@section('actions')
    <a href="{{ route('attendance.members', ['date' => $date]) }}" class="btn btn-light btn-sm">
        <i class="bi bi-people me-1"></i> Member Attendance
    </a>
    @can('permission', 'attendance.create')
        <a href="{{ route('attendance.create', ['date' => $date]) }}" class="btn btn-accent btn-sm">
            <i class="bi bi-clipboard-plus me-1"></i> Record Attendance
        </a>
    @endcan
@endsection

@section('content')
    <div class="row g-3 mb-3">
        <div class="col-6 col-xl">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-clipboard-check"></i></span>
                    <span class="stat-label">Total check-ins</span>
                </div>
                <div class="stat-value">{{ number_format($stats['total']) }}</div>
            </div>
        </div>
        <div class="col-6 col-xl">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-people"></i></span>
                    <span class="stat-label">Members</span>
                </div>
                <div class="stat-value">{{ number_format($stats['members']) }}</div>
            </div>
        </div>
        <div class="col-6 col-xl">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-person-badge"></i></span>
                    <span class="stat-label">Trainers</span>
                </div>
                <div class="stat-value">{{ number_format($stats['trainers']) }}</div>
            </div>
        </div>
        <div class="col-6 col-xl">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-person-vcard"></i></span>
                    <span class="stat-label">Staff</span>
                </div>
                <div class="stat-value">{{ number_format($stats['staff']) }}</div>
            </div>
        </div>
        <div class="col-6 col-xl">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-hourglass-split"></i></span>
                    <span class="stat-label">Currently in</span>
                </div>
                <div class="stat-value">{{ number_format($stats['currently_in']) }}</div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-4">
            <form method="GET" action="{{ route('attendance.index') }}" class="row g-2 align-items-end mb-4">
                <div class="col-12 col-lg-2">
                    <label for="date" class="form-label">Date</label>
                    <input id="date" type="date" name="date" value="{{ $date }}" class="form-control" required>
                </div>
                <div class="col-12 col-lg-3">
                    <label for="search" class="form-label">Search</label>
                    <input id="search" type="text" name="search" value="{{ $search }}" class="form-control"
                           placeholder="Name, code, phone or notes">
                </div>
                <div class="col-6 col-lg-2">
                    <label for="type" class="form-label">Attendee type</label>
                    <select id="type" name="type" class="form-select">
                        <option value="">All types</option>
                        @foreach ($types as $value => $label)
                            <option value="{{ $value }}" @selected($type === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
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
                <div class="col-6 col-lg-1">
                    <button type="submit" class="btn btn-dark-soft w-100" title="Filter">
                        <i class="bi bi-funnel"></i>
                    </button>
                </div>
                <div class="col-6 col-lg-2 d-flex gap-2">
                    <a href="{{ route('attendance.index') }}" class="btn btn-light flex-fill">Today</a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-clean align-middle">
                    <thead>
                        <tr>
                            <th>Attendee</th>
                            <th>Date</th>
                            <th>Check in</th>
                            <th>Check out</th>
                            <th>Duration</th>
                            <th>Status</th>
                            <th>Method</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($attendance as $record)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="stat-icon stat-icon-sm">
                                            <i class="bi {{ $record->attendee_type === 'member' ? 'bi-person' : ($record->attendee_type === 'trainer' ? 'bi-person-badge' : 'bi-person-vcard') }}"></i>
                                        </span>
                                        <div>
                                            <div class="fw-semibold">{{ $record->attendee_name }}</div>
                                            <div class="text-muted small">
                                                {{ $record->attendee_code ?: '-' }}
                                                <span class="text-uppercase">· {{ $record->attendee_type }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="small">{{ $record->attendance_date?->format('d M Y') ?? '-' }}</td>
                                <td class="small fw-semibold">{{ $record->check_in?->format('h:i A') ?? '-' }}</td>
                                <td class="small">
                                    {{ $record->check_out?->format('h:i A') ?? '—' }}
                                </td>
                                <td class="small text-muted">
                                    {{ $record->duration_minutes !== null ? $record->duration_minutes.' min' : '—' }}
                                </td>
                                <td>
                                    @if ($record->status === 'present')
                                        <span class="badge-soft badge-soft-success">Present</span>
                                    @elseif ($record->status === 'late')
                                        <span class="badge-soft badge-soft-warning">Late</span>
                                    @elseif ($record->status === 'absent')
                                        <span class="badge-soft badge-soft-danger">Absent</span>
                                    @else
                                        <span class="badge-soft badge-soft-muted">Half day</span>
                                    @endif
                                </td>
                                <td class="text-capitalize small">{{ str_replace('_', ' ', $record->method) }}</td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        @can('permission', 'attendance.update')
                                            @if (! $record->check_out)
                                                <form method="POST" action="{{ route('attendance.checkout', $record) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn btn-sm btn-light" title="Check out">
                                                        <i class="bi bi-box-arrow-right"></i>
                                                    </button>
                                                </form>
                                            @endif
                                            <a href="{{ route('attendance.edit', $record) }}" class="btn btn-sm btn-light" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        @endcan
                                        @can('permission', 'attendance.delete')
                                            <form method="POST" action="{{ route('attendance.destroy', $record) }}"
                                                  onsubmit="return confirm('Delete this attendance record?');">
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
                                <td colspan="8" class="text-center text-muted py-4">
                                    No attendance records for {{ \Illuminate\Support\Carbon::parse($date)->format('d M Y') }}.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $attendance->links() }}
            </div>
        </div>
    </div>
@endsection
