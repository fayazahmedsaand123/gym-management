@extends('layouts.app')

@section('title', $member->full_name)
@section('subtitle', 'Member profile, membership history and activity.')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('members.index') }}">Members</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ $member->full_name }}</li>
@endsection

@section('actions')
    @can('permission', 'members.update')
        <a href="{{ route('members.renew', $member) }}" class="btn btn-accent btn-sm">
            <i class="bi bi-arrow-repeat me-1"></i> Renew
        </a>
        <a href="{{ route('members.edit', $member) }}" class="btn btn-light btn-sm">
            <i class="bi bi-pencil me-1"></i> Edit
        </a>
    @endcan
    @can('permission', 'training_packages.create')
        <a href="{{ route('member-packages.create', $member) }}" class="btn btn-light btn-sm">
            <i class="bi bi-box-seam me-1"></i> Assign Package
        </a>
    @endcan
    <a href="{{ route('members.card', $member) }}" class="btn btn-light btn-sm" target="_blank">
        <i class="bi bi-person-vcard me-1"></i> Card
    </a>
@endsection

@section('content')
    <div class="card mb-3 overflow-hidden">
        <div class="profile-cover" style="background-image: url('{{ $member->photo_url ?: 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=1400' }}')"></div>
        <div class="card-body p-4">
            <div class="d-flex flex-wrap align-items-center gap-3">
                <span class="avatar-circle profile-avatar profile-avatar-raised">
                    @if ($member->photo_url)
                        <img src="{{ $member->photo_url }}" alt="{{ $member->full_name }}">
                    @else
                        {{ str($member->full_name)->substr(0, 1)->upper() }}
                    @endif
                </span>

                <div class="flex-grow-1 min-w-0">
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <h2 class="hero-title mb-0">{{ $member->full_name }}</h2>
                        @if ($member->status === 'active')
                            <span class="badge-soft badge-soft-success">Active</span>
                        @elseif ($member->status === 'expired')
                            <span class="badge-soft badge-soft-warning">Expired</span>
                        @else
                            <span class="badge-soft badge-soft-muted">Inactive</span>
                        @endif
                    </div>
                    <div class="text-muted small mt-1">
                        <span class="me-3"><i class="bi bi-upc-scan me-1"></i>{{ $member->member_code }}</span>
                        <span class="me-3"><i class="bi bi-telephone me-1"></i>{{ $member->phone }}</span>
                        @if ($member->email)
                            <span><i class="bi bi-envelope me-1"></i>{{ $member->email }}</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-cash-coin"></i></span>
                    <span class="stat-label">Total paid</span>
                </div>
                <div class="stat-value">{{ config('gym.currency_symbol') }}{{ number_format($stats['total_paid'], 0) }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-calendar-check"></i></span>
                    <span class="stat-label">Attendance</span>
                </div>
                <div class="stat-value">{{ number_format($stats['attendance_count']) }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-activity"></i></span>
                    <span class="stat-label">Measurements</span>
                </div>
                <div class="stat-value">{{ number_format($stats['measurement_count']) }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-stopwatch"></i></span>
                    <span class="stat-label">Active packages</span>
                </div>
                <div class="stat-value">{{ number_format($stats['active_packages']) }}</div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-4">
            <ul class="nav nav-tabs profile-tabs mb-4" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-overview" type="button" role="tab">
                        Overview
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-membership" type="button" role="tab">
                        Membership
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-payments" type="button" role="tab">
                        Payments
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-attendance" type="button" role="tab">
                        Attendance
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-measurements" type="button" role="tab">
                        Measurements
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-training" type="button" role="tab">
                        Training
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-diet" type="button" role="tab">
                        Diet Plans
                    </button>
                </li>
            </ul>

            <div class="tab-content">
                <div class="tab-pane fade show active" id="tab-overview" role="tabpanel">
                    <div class="row g-4">
                        <div class="col-12 col-xl-7">
                            <h3 class="chart-title">Personal details</h3>
                            <div class="detail-list">
                                <div class="detail-row"><span>Member code</span><strong>{{ $member->member_code }}</strong></div>
                                <div class="detail-row"><span>Gender</span><strong>{{ $member->gender ? ucfirst($member->gender) : '-' }}</strong></div>
                                <div class="detail-row"><span>Date of birth</span><strong>{{ $member->date_of_birth?->format('d M Y') ?? '-' }}</strong></div>
                                <div class="detail-row"><span>Blood group</span><strong>{{ $member->blood_group ?: '-' }}</strong></div>
                                <div class="detail-row"><span>City</span><strong>{{ $member->city ?: '-' }}</strong></div>
                                <div class="detail-row"><span>Address</span><strong>{{ $member->address ?: '-' }}</strong></div>
                                <div class="detail-row"><span>Emergency contact</span><strong>{{ $member->emergency_contact ?: '-' }}</strong></div>
                                <div class="detail-row"><span>Joining date</span><strong>{{ $member->joining_date?->format('d M Y') ?? '-' }}</strong></div>
                            </div>

                            @if ($member->notes)
                                <div class="mt-3">
                                    <div class="small text-muted text-uppercase fw-semibold mb-1">Notes</div>
                                    <p class="mb-0 small">{{ $member->notes }}</p>
                                </div>
                            @endif
                        </div>

                        <div class="col-12 col-xl-5">
                            <h3 class="chart-title">Current membership</h3>
                            @if ($member->currentMembership)
                                <div class="summary-box">
                                    <div class="summary-row"><span>Plan</span><strong>{{ $member->currentMembership->plan?->name }}</strong></div>
                                    <div class="summary-row"><span>Start date</span><strong>{{ $member->currentMembership->start_date->format('d M Y') }}</strong></div>
                                    <div class="summary-row"><span>Expiry date</span><strong>{{ $member->currentMembership->end_date->format('d M Y') }}</strong></div>
                                    <div class="summary-row"><span>Plan price</span><strong>{{ config('gym.currency_symbol') }}{{ number_format($member->currentMembership->price, 0) }}</strong></div>
                                    @php($daysLeft = (int) today()->diffInDays($member->currentMembership->end_date, false))
                                    <div class="summary-row summary-total"><span>Days remaining</span><strong>{{ $daysLeft }}</strong></div>
                                </div>
                            @else
                                <div class="empty-state">
                                    <i class="bi bi-calendar-x"></i>
                                    <p>No active membership. Renew to continue access.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="tab-membership" role="tabpanel">
                    <div class="table-responsive">
                        <table class="table table-clean align-middle">
                            <thead>
                                <tr>
                                    <th>Plan</th>
                                    <th>Start</th>
                                    <th>End</th>
                                    <th>Price</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($member->memberships as $membership)
                                    <tr>
                                        <td class="fw-semibold">{{ $membership->plan?->name ?? 'Deleted plan' }}</td>
                                        <td>{{ $membership->start_date->format('d M Y') }}</td>
                                        <td>{{ $membership->end_date->format('d M Y') }}</td>
                                        <td>{{ config('gym.currency_symbol') }}{{ number_format($membership->price, 0) }}</td>
                                        <td>
                                            @if ($membership->isActive())
                                                <span class="badge-soft badge-soft-success">Active</span>
                                            @elseif ($membership->status === 'cancelled')
                                                <span class="badge-soft badge-soft-danger">Cancelled</span>
                                            @elseif ($membership->status === 'pending')
                                                <span class="badge-soft badge-soft-warning">Pending</span>
                                            @else
                                                <span class="badge-soft badge-soft-muted">Expired</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">No membership history.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="tab-pane fade" id="tab-payments" role="tabpanel">
                    <div class="table-responsive">
                        <table class="table table-clean align-middle">
                            <thead>
                                <tr>
                                    <th>Code</th>
                                    <th>Date</th>
                                    <th>Type</th>
                                    <th>Method</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($member->payments as $payment)
                                    <tr>
                                        <td class="fw-semibold">{{ $payment->payment_code }}</td>
                                        <td>{{ $payment->payment_date?->format('d M Y') ?? '-' }}</td>
                                        <td class="text-capitalize">{{ str_replace('_', ' ', $payment->payment_type) }}</td>
                                        <td class="text-capitalize">{{ str_replace('_', ' ', $payment->payment_method) }}</td>
                                        <td>{{ config('gym.currency_symbol') }}{{ number_format($payment->total, 0) }}</td>
                                        <td>
                                            @if ($payment->status === 'paid')
                                                <span class="badge-soft badge-soft-success">Paid</span>
                                            @elseif ($payment->status === 'pending')
                                                <span class="badge-soft badge-soft-warning">Pending</span>
                                            @elseif ($payment->status === 'overdue')
                                                <span class="badge-soft badge-soft-danger">Overdue</span>
                                            @else
                                                <span class="badge-soft badge-soft-muted">{{ ucfirst($payment->status) }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">No payments recorded.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="tab-pane fade" id="tab-attendance" role="tabpanel">
                    <div class="table-responsive">
                        <table class="table table-clean align-middle">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Check in</th>
                                    <th>Check out</th>
                                    <th>Method</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($member->attendance as $attendance)
                                    <tr>
                                        <td>{{ $attendance->attendance_date?->format('d M Y') ?? '-' }}</td>
                                        <td>{{ $attendance->check_in?->format('h:i A') ?? '-' }}</td>
                                        <td>{{ $attendance->check_out?->format('h:i A') ?? '-' }}</td>
                                        <td class="text-capitalize">{{ $attendance->method }}</td>
                                        <td>
                                            @if ($attendance->status === 'present')
                                                <span class="badge-soft badge-soft-success">Present</span>
                                            @elseif ($attendance->status === 'late')
                                                <span class="badge-soft badge-soft-warning">Late</span>
                                            @elseif ($attendance->status === 'absent')
                                                <span class="badge-soft badge-soft-danger">Absent</span>
                                            @else
                                                <span class="badge-soft badge-soft-muted">Half day</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">No attendance records.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="tab-pane fade" id="tab-measurements" role="tabpanel">
                    <div class="table-responsive">
                        <table class="table table-clean align-middle">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Weight</th>
                                    <th>Height</th>
                                    <th>BMI</th>
                                    <th>Body fat</th>
                                    <th>Waist</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($member->measurements as $measurement)
                                    <tr>
                                        <td>{{ $measurement->measurement_date?->format('d M Y') ?? '-' }}</td>
                                        <td>{{ number_format($measurement->weight_kg, 1) }} kg</td>
                                        <td>{{ number_format($measurement->height_cm, 1) }} cm</td>
                                        <td>{{ $measurement->bmi ? number_format($measurement->bmi, 1) : '-' }}</td>
                                        <td>{{ $measurement->body_fat_percentage ? number_format($measurement->body_fat_percentage, 1).'%' : '-' }}</td>
                                        <td>{{ $measurement->waist_cm ? number_format($measurement->waist_cm, 1).' cm' : '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">No body measurements recorded.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="tab-pane fade" id="tab-training" role="tabpanel">
                    <div class="table-responsive">
                        <table class="table table-clean align-middle">
                            <thead>
                                <tr>
                                    <th>Package</th>
                                    <th>Trainer</th>
                                    <th>Period</th>
                                    <th>Sessions</th>
                                    <th>Price</th>
                                    <th>Status</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($member->trainingPackages as $assignment)
                                    <tr>
                                        <td class="fw-semibold">{{ $assignment->package?->name ?? 'Deleted package' }}</td>
                                        <td>{{ $assignment->trainer?->full_name ?? '-' }}</td>
                                        <td class="small">
                                            {{ $assignment->start_date?->format('d M Y') }}
                                            <span class="text-muted">to</span>
                                            {{ $assignment->end_date?->format('d M Y') ?? '-' }}
                                        </td>
                                        <td>
                                            <span class="fw-semibold">{{ $assignment->used_sessions }}</span>
                                            <span class="text-muted">/ {{ $assignment->total_sessions }}</span>
                                            <div class="text-muted small">{{ $assignment->remainingSessions() }} remaining</div>
                                        </td>
                                        <td>{{ config('gym.currency_symbol') }}{{ number_format($assignment->price, 0) }}</td>
                                        <td>
                                            @if ($assignment->status === 'active')
                                                <span class="badge-soft badge-soft-success">Active</span>
                                            @elseif ($assignment->status === 'completed')
                                                <span class="badge-soft badge-soft-muted">Completed</span>
                                            @else
                                                <span class="badge-soft badge-soft-danger">Cancelled</span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            @if ($assignment->status === 'active')
                                                @can('permission', 'training_packages.update')
                                                    <div class="d-inline-flex gap-1">
                                                        <form method="POST" action="{{ route('member-packages.session', $assignment) }}">
                                                            @csrf
                                                            @method('PATCH')
                                                            <button type="submit" class="btn btn-sm btn-light" title="Record session"
                                                                    @disabled($assignment->remainingSessions() <= 0)>
                                                                <i class="bi bi-check2-square"></i>
                                                            </button>
                                                        </form>
                                                        <form method="POST" action="{{ route('member-packages.cancel', $assignment) }}"
                                                              onsubmit="return confirm('Cancel this training package?');">
                                                            @csrf
                                                            @method('PATCH')
                                                            <button type="submit" class="btn btn-sm btn-light text-danger" title="Cancel package">
                                                                <i class="bi bi-x-circle"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                @endcan
                                            @else
                                                <span class="text-muted small">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">No training packages assigned.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="tab-pane fade" id="tab-diet" role="tabpanel">
                    <div class="table-responsive">
                        <table class="table table-clean align-middle">
                            <thead>
                                <tr>
                                    <th>Plan</th>
                                    <th>Trainer</th>
                                    <th>Goal</th>
                                    <th>Start</th>
                                    <th>End</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($member->dietPlans as $dietPlan)
                                    <tr>
                                        <td class="fw-semibold">{{ $dietPlan->name }}</td>
                                        <td>{{ $dietPlan->trainer?->full_name ?? '-' }}</td>
                                        <td>{{ $dietPlan->goal ?: '-' }}</td>
                                        <td>{{ $dietPlan->start_date?->format('d M Y') ?? '-' }}</td>
                                        <td>{{ $dietPlan->end_date?->format('d M Y') ?? '-' }}</td>
                                        <td>
                                            @if ($dietPlan->status === 'active')
                                                <span class="badge-soft badge-soft-success">Active</span>
                                            @elseif ($dietPlan->status === 'completed')
                                                <span class="badge-soft badge-soft-muted">Completed</span>
                                            @else
                                                <span class="badge-soft badge-soft-danger">Cancelled</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">No diet plans assigned.</td>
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
