@extends('layouts.app')

@section('title', $trainer->full_name)
@section('subtitle', 'Trainer profile, packages, classes and member assignments.')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('trainers.index') }}">Trainers</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ $trainer->full_name }}</li>
@endsection

@section('actions')
    @can('permission', 'trainers.update')
        <a href="{{ route('trainers.edit', $trainer) }}" class="btn btn-accent btn-sm">
            <i class="bi bi-pencil me-1"></i> Edit Trainer
        </a>
    @endcan
@endsection

@section('content')
    <div class="card mb-3 overflow-hidden">
        <div class="profile-cover" style="background-image: url('{{ $trainer->photo_url ?: 'https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?w=1400' }}')"></div>
        <div class="card-body p-4">
            <div class="d-flex flex-wrap align-items-center gap-3">
                <span class="avatar-circle profile-avatar profile-avatar-raised">
                    @if ($trainer->photo_url)
                        <img src="{{ $trainer->photo_url }}" alt="{{ $trainer->full_name }}">
                    @else
                        {{ str($trainer->full_name)->substr(0, 1)->upper() }}
                    @endif
                </span>

                <div class="flex-grow-1 min-w-0">
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <h2 class="hero-title mb-0">{{ $trainer->full_name }}</h2>
                        @if ($trainer->status === 'active')
                            <span class="badge-soft badge-soft-success">Active</span>
                        @else
                            <span class="badge-soft badge-soft-muted">Inactive</span>
                        @endif
                    </div>
                    <div class="text-muted small mt-1">
                        <span class="me-3"><i class="bi bi-upc-scan me-1"></i>{{ $trainer->trainer_code }}</span>
                        <span class="me-3"><i class="bi bi-telephone me-1"></i>{{ $trainer->phone }}</span>
                        @if ($trainer->email)
                            <span class="me-3"><i class="bi bi-envelope me-1"></i>{{ $trainer->email }}</span>
                        @endif
                        @if ($trainer->specialization)
                            <span><i class="bi bi-award me-1"></i>{{ $trainer->specialization }}</span>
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
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-people"></i></span>
                    <span class="stat-label">Active members</span>
                </div>
                <div class="stat-value">{{ number_format($stats['active_members']) }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-box-seam"></i></span>
                    <span class="stat-label">Packages</span>
                </div>
                <div class="stat-value">{{ number_format($stats['packages']) }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-calendar2-week"></i></span>
                    <span class="stat-label">Classes</span>
                </div>
                <div class="stat-value">{{ number_format($stats['classes']) }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-check2-square"></i></span>
                    <span class="stat-label">Sessions delivered</span>
                </div>
                <div class="stat-value">{{ number_format($stats['sessions_used']) }}</div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-12 col-xl-5">
            <div class="card h-100">
                <div class="card-body p-4">
                    <h3 class="chart-title mb-3">Trainer details</h3>
                    <div class="detail-list">
                        <div class="detail-row"><span>Trainer code</span><strong>{{ $trainer->trainer_code }}</strong></div>
                        <div class="detail-row"><span>Specialization</span><strong>{{ $trainer->specialization ?: '-' }}</strong></div>
                        <div class="detail-row"><span>Qualification</span><strong>{{ $trainer->qualification ?: '-' }}</strong></div>
                        <div class="detail-row"><span>Experience</span><strong>{{ $trainer->experience_years !== null ? $trainer->experience_years.' years' : '-' }}</strong></div>
                        <div class="detail-row"><span>Joining date</span><strong>{{ $trainer->joining_date?->format('d M Y') ?? '-' }}</strong></div>
                        <div class="detail-row"><span>Working hours</span><strong>{{ $trainer->working_hours ?: '-' }}</strong></div>
                        <div class="detail-row"><span>Salary</span><strong>{{ $trainer->salary !== null ? config('gym.currency_symbol').number_format($trainer->salary, 0) : '-' }}</strong></div>
                    </div>

                    @if ($trainer->bio)
                        <div class="mt-3">
                            <div class="small text-muted text-uppercase fw-semibold mb-1">Bio</div>
                            <p class="mb-0 small">{{ $trainer->bio }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-7">
            <div class="card h-100">
                <div class="card-body p-4">
                    <h3 class="chart-title mb-3">Training packages</h3>
                    <div class="table-responsive">
                        <table class="table table-clean align-middle">
                            <thead>
                                <tr>
                                    <th>Package</th>
                                    <th>Sessions</th>
                                    <th>Price</th>
                                    <th>Active</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($trainer->trainingPackages as $package)
                                    <tr>
                                        <td>
                                            <a href="{{ route('training-packages.show', $package) }}" class="fw-semibold text-dark">
                                                {{ $package->name }}
                                            </a>
                                            <div class="text-muted small">{{ $package->duration_days }} days</div>
                                        </td>
                                        <td>{{ $package->sessions_count }}</td>
                                        <td>{{ config('gym.currency_symbol') }}{{ number_format($package->price, 0) }}</td>
                                        <td>{{ $package->active_members_count }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">No packages assigned to this trainer.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-4">
            <h3 class="chart-title mb-3">Recent member assignments</h3>
            <div class="table-responsive">
                <table class="table table-clean align-middle">
                    <thead>
                        <tr>
                            <th>Member</th>
                            <th>Package</th>
                            <th>Period</th>
                            <th>Sessions</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($trainer->memberPackages as $assignment)
                            <tr>
                                <td>
                                    @if ($assignment->member)
                                        <a href="{{ route('members.show', $assignment->member) }}" class="fw-semibold text-dark">
                                            {{ $assignment->member->full_name }}
                                        </a>
                                        <div class="text-muted small">{{ $assignment->member->member_code }}</div>
                                    @else
                                        <span class="text-muted">Deleted member</span>
                                    @endif
                                </td>
                                <td>{{ $assignment->package?->name ?? '-' }}</td>
                                <td class="small">
                                    {{ $assignment->start_date?->format('d M Y') }}
                                    <span class="text-muted">to</span>
                                    {{ $assignment->end_date?->format('d M Y') ?? '-' }}
                                </td>
                                <td>
                                    <span class="fw-semibold">{{ $assignment->used_sessions }}</span>
                                    <span class="text-muted">/ {{ $assignment->total_sessions }}</span>
                                </td>
                                <td>
                                    @if ($assignment->status === 'active')
                                        <span class="badge-soft badge-soft-success">Active</span>
                                    @elseif ($assignment->status === 'completed')
                                        <span class="badge-soft badge-soft-muted">Completed</span>
                                    @else
                                        <span class="badge-soft badge-soft-danger">Cancelled</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">No member assignments yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
