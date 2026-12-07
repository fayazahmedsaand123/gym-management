@extends('layouts.app')

@section('title', $staff->name)
@section('subtitle', 'Staff profile, payroll details, linked account and attendance.')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('staff.index') }}">Staff</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ $staff->name }}</li>
@endsection

@section('actions')
    @can('permission', 'staff.update')
        <a href="{{ route('staff.edit', $staff) }}" class="btn btn-accent btn-sm">
            <i class="bi bi-pencil me-1"></i> Edit Staff
        </a>
    @endcan
@endsection

@section('content')
    <div class="card mb-3 overflow-hidden">
        <div class="profile-cover" style="background-image: url('https://images.unsplash.com/photo-1571902943202-507ec2618e8f?w=1400')"></div>
        <div class="card-body p-4">
            <div class="d-flex flex-wrap align-items-center gap-3">
                <span class="avatar-circle profile-avatar profile-avatar-raised">{{ str($staff->name)->substr(0, 1)->upper() }}</span>

                <div class="flex-grow-1 min-w-0">
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <h2 class="hero-title mb-0">{{ $staff->name }}</h2>
                        @if ($staff->status === 'active')
                            <span class="badge-soft badge-soft-success">Active</span>
                        @else
                            <span class="badge-soft badge-soft-muted">Inactive</span>
                        @endif
                    </div>
                    <div class="text-muted small mt-1">
                        <span class="me-3"><i class="bi bi-upc-scan me-1"></i>{{ $staff->staff_code }}</span>
                        <span class="me-3"><i class="bi bi-briefcase me-1"></i>{{ $staff->designation }}</span>
                        <span class="me-3"><i class="bi bi-telephone me-1"></i>{{ $staff->phone }}</span>
                        @if ($staff->email)
                            <span class="me-3"><i class="bi bi-envelope me-1"></i>{{ $staff->email }}</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-6 col-xl-4">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-clipboard-check"></i></span>
                    <span class="stat-label">Total attendance</span>
                </div>
                <div class="stat-value">{{ number_format($stats['total_attendance']) }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-4">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-calendar-check"></i></span>
                    <span class="stat-label">This month</span>
                </div>
                <div class="stat-value">{{ number_format($stats['attendance_this_month']) }}</div>
            </div>
        </div>
        <div class="col-12 col-xl-4">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-clock-history"></i></span>
                    <span class="stat-label">Last check-in</span>
                </div>
                <div class="stat-value fs-5">
                    {{ $stats['last_check_in'] ? \Carbon\Carbon::parse($stats['last_check_in'])->format('d M Y, h:i A') : 'No records' }}
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-12 col-xl-5">
            <div class="card h-100">
                <div class="card-body p-4">
                    <h3 class="chart-title mb-3">Staff details</h3>
                    <div class="detail-list">
                        <div class="detail-row"><span>Staff code</span><strong>{{ $staff->staff_code }}</strong></div>
                        <div class="detail-row"><span>Designation</span><strong>{{ $staff->designation }}</strong></div>
                        <div class="detail-row"><span>Joining date</span><strong>{{ $staff->joining_date?->format('d M Y') ?? '-' }}</strong></div>
                        <div class="detail-row"><span>Salary</span><strong>{{ $staff->salary !== null ? config('gym.currency_symbol').number_format($staff->salary, 0) : '-' }}</strong></div>
                        <div class="detail-row"><span>Status</span><strong>{{ ucfirst($staff->status) }}</strong></div>
                        <div class="detail-row">
                            <span>Linked account</span>
                            <strong>
                                @if ($staff->user)
                                    {{ $staff->user->name }}
                                    @if ($staff->user->role)
                                        <span class="text-muted">({{ $staff->user->role->name }})</span>
                                    @endif
                                @else
                                    Not linked
                                @endif
                            </strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-7">
            <div class="card h-100">
                <div class="card-body p-4">
                    <h3 class="chart-title mb-3">Recent attendance</h3>
                    <div class="table-responsive">
                        <table class="table table-clean align-middle">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Check in</th>
                                    <th>Check out</th>
                                    <th>Duration</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($staff->attendance as $record)
                                    <tr>
                                        <td>{{ $record->attendance_date?->format('d M Y') ?? '-' }}</td>
                                        <td>{{ $record->check_in?->format('h:i A') ?? '-' }}</td>
                                        <td>{{ $record->check_out?->format('h:i A') ?? '-' }}</td>
                                        <td>{{ $record->duration_minutes !== null ? $record->duration_minutes.' min' : '-' }}</td>
                                        <td>
                                            <span class="badge-soft {{ $record->status === 'present' ? 'badge-soft-success' : ($record->status === 'absent' ? 'badge-soft-danger' : 'badge-soft-warning') }}">
                                                {{ \App\Models\Attendance::STATUSES[$record->status] ?? ucfirst($record->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">No attendance records for this staff member.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
