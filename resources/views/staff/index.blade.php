@extends('layouts.app')

@section('title', 'Staff')
@section('subtitle', 'Manage non-training staff, payroll details and attendance.')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Staff</li>
@endsection

@section('actions')
    @can('permission', 'staff.create')
        <a href="{{ route('staff.create') }}" class="btn btn-accent btn-sm">
            <i class="bi bi-person-plus me-1"></i> Add Staff
        </a>
    @endcan
@endsection

@section('content')
    <x-module-hero
        image="https://images.unsplash.com/photo-1571902943202-507ec2618e8f?w=1400"
        eyebrow="Club operations"
        title="The team behind the club."
        text="Payroll, attendance and account access for every staff member."
    />

    <div class="row row-cols-2 row-cols-xl-4 g-3 mb-4">
        <div class="col">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-people"></i></span>
                    <span class="stat-label">Total staff</span>
                </div>
                <div class="stat-value">{{ number_format($summary['total']) }}</div>
            </div>
        </div>
        <div class="col">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-person-check"></i></span>
                    <span class="stat-label">Active</span>
                </div>
                <div class="stat-value">{{ number_format($summary['active']) }}</div>
            </div>
        </div>
        <div class="col">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm stat-icon-warning"><i class="bi bi-person-dash"></i></span>
                    <span class="stat-label">Inactive</span>
                </div>
                <div class="stat-value">{{ number_format($summary['inactive']) }}</div>
            </div>
        </div>
        <div class="col">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-cash-stack"></i></span>
                    <span class="stat-label">Monthly payroll</span>
                </div>
                <div class="stat-value">{{ config('gym.currency_symbol') }} {{ number_format($summary['payroll'], 0) }}</div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-4">
            <form method="GET" action="{{ route('staff.index') }}" class="row g-2 align-items-end mb-4">
                <div class="col-12 col-lg-5">
                    <label for="search" class="form-label">Search</label>
                    <input id="search" type="text" name="search" value="{{ $search }}" class="form-control"
                           placeholder="Name, code, email, phone or designation">
                </div>
                <div class="col-6 col-lg-3">
                    <label for="status" class="form-label">Status</label>
                    <select id="status" name="status" class="form-select">
                        <option value="">All statuses</option>
                        <option value="active" @selected($status === 'active')>Active</option>
                        <option value="inactive" @selected($status === 'inactive')>Inactive</option>
                    </select>
                </div>
                <div class="col-6 col-lg-2">
                    <button type="submit" class="btn btn-dark-soft w-100">
                        <i class="bi bi-funnel me-1"></i> Filter
                    </button>
                </div>
                <div class="col-12 col-lg-2">
                    <a href="{{ route('staff.index') }}" class="btn btn-light w-100">Reset</a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-clean align-middle">
                    <thead>
                        <tr>
                            <th>Staff member</th>
                            <th>Contact</th>
                            <th>Designation</th>
                            <th>Joined</th>
                            <th>Attendance</th>
                            <th>User account</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($staff as $member)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="avatar-circle">{{ str($member->name)->substr(0, 1)->upper() }}</span>
                                        <div>
                                            <a href="{{ route('staff.show', $member) }}" class="fw-semibold text-dark">
                                                {{ $member->name }}
                                            </a>
                                            <div class="text-muted small">{{ $member->staff_code }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="small">{{ $member->phone }}</div>
                                    <div class="text-muted small">{{ $member->email ?: 'No email' }}</div>
                                </td>
                                <td>{{ $member->designation }}</td>
                                <td>{{ $member->joining_date?->format('d M Y') ?? '-' }}</td>
                                <td>
                                    <div class="small fw-semibold">{{ number_format($member->attendance_count) }} records</div>
                                </td>
                                <td>
                                    @if ($member->user)
                                        <span class="badge-soft badge-soft-success">{{ $member->user->name }}</span>
                                    @else
                                        <span class="text-muted small">Not linked</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($member->status === 'active')
                                        <span class="badge-soft badge-soft-success">Active</span>
                                    @else
                                        <span class="badge-soft badge-soft-muted">Inactive</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('staff.show', $member) }}" class="btn btn-sm btn-light" title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        @can('permission', 'staff.update')
                                            <a href="{{ route('staff.edit', $member) }}" class="btn btn-sm btn-light" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        @endcan
                                        @can('permission', 'staff.delete')
                                            <form method="POST" action="{{ route('staff.destroy', $member) }}"
                                                  onsubmit="return confirm('Delete this staff member?');">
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
                                <td colspan="8" class="text-center text-muted py-4">No staff members found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $staff->links() }}
            </div>
        </div>
    </div>
@endsection
