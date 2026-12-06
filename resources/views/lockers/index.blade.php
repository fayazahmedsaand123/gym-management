@extends('layouts.app')

@section('title', 'Lockers')
@section('subtitle', 'Manage locker inventory and active member assignments.')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Lockers</li>
@endsection

@section('actions')
    @can('permission', 'lockers.create')
        <a href="{{ route('lockers.create') }}" class="btn btn-accent btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Add Locker
        </a>
    @endcan
@endsection

@section('content')
    <div class="row g-3 mb-3">
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-lock"></i></span>
                    <span class="stat-label">Total lockers</span>
                </div>
                <div class="stat-value">{{ number_format($stats['total']) }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-unlock"></i></span>
                    <span class="stat-label">Available</span>
                </div>
                <div class="stat-value">{{ number_format($stats['available']) }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-person-check"></i></span>
                    <span class="stat-label">Occupied</span>
                </div>
                <div class="stat-value">{{ number_format($stats['occupied']) }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-cone-striped"></i></span>
                    <span class="stat-label">Maintenance</span>
                </div>
                <div class="stat-value">{{ number_format($stats['maintenance']) }}</div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-4">
            <form method="GET" action="{{ route('lockers.index') }}" class="row g-2 align-items-end mb-4">
                <div class="col-12 col-lg-4">
                    <label for="search" class="form-label">Search</label>
                    <input id="search" type="text" name="search" value="{{ $search }}" class="form-control"
                           placeholder="Locker number, location or member">
                </div>
                <div class="col-6 col-lg-2">
                    <label for="location" class="form-label">Location</label>
                    <select id="location" name="location" class="form-select">
                        <option value="">All locations</option>
                        @foreach ($locations as $locationOption)
                            <option value="{{ $locationOption }}" @selected($location === $locationOption)>{{ $locationOption }}</option>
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
                <div class="col-6 col-lg-2 d-flex gap-2">
                    <button type="submit" class="btn btn-dark-soft w-100" title="Filter">
                        <i class="bi bi-funnel"></i>
                    </button>
                    <a href="{{ route('lockers.index') }}" class="btn btn-light" title="Reset">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-clean align-middle">
                    <thead>
                        <tr>
                            <th>Locker</th>
                            <th>Location</th>
                            <th>Price</th>
                            <th>Assigned to</th>
                            <th>Assignments</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($lockers as $locker)
                            <tr>
                                <td>
                                    <a href="{{ route('lockers.show', $locker) }}" class="fw-semibold text-dark">
                                        {{ $locker->locker_number }}
                                    </a>
                                </td>
                                <td class="small">{{ $locker->location ?: '-' }}</td>
                                <td class="small">
                                    {{ $locker->price !== null ? config('gym.currency_symbol').number_format((float) $locker->price, 0) : '-' }}
                                </td>
                                <td class="small">
                                    @if ($locker->activeAssignment?->member)
                                        <a href="{{ route('members.show', $locker->activeAssignment->member) }}" class="text-dark">
                                            {{ $locker->activeAssignment->member->full_name }}
                                        </a>
                                        <div class="text-muted">Ends {{ $locker->activeAssignment->end_date?->format('d M Y') ?? '-' }}</div>
                                    @else
                                        <span class="text-muted">Unassigned</span>
                                    @endif
                                </td>
                                <td class="small">{{ $locker->assignments_count }}</td>
                                <td>
                                    @if ($locker->status === 'available')
                                        <span class="badge-soft badge-soft-success">Available</span>
                                    @elseif ($locker->status === 'occupied')
                                        <span class="badge-soft badge-soft-warning">Occupied</span>
                                    @elseif ($locker->status === 'maintenance')
                                        <span class="badge-soft badge-soft-danger">Maintenance</span>
                                    @else
                                        <span class="badge-soft badge-soft-muted">Reserved</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('lockers.show', $locker) }}" class="btn btn-sm btn-light" title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        @can('permission', 'lockers.update')
                                            @if ($locker->status === 'available')
                                                <a href="{{ route('lockers.show', $locker) }}#assign-locker" class="btn btn-sm btn-light" title="Assign">
                                                    <i class="bi bi-person-plus"></i>
                                                </a>
                                            @endif
                                            @if ($locker->activeAssignment)
                                                <form method="POST" action="{{ route('locker-assignments.release', $locker->activeAssignment) }}"
                                                      onsubmit="return confirm('Release this locker assignment?');">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn btn-sm btn-light text-warning" title="Release">
                                                        <i class="bi bi-box-arrow-right"></i>
                                                    </button>
                                                </form>
                                            @endif
                                            <a href="{{ route('lockers.edit', $locker) }}" class="btn btn-sm btn-light" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        @endcan
                                        @can('permission', 'lockers.delete')
                                            <form method="POST" action="{{ route('lockers.destroy', $locker) }}"
                                                  onsubmit="return confirm('Delete this locker?');">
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
                                <td colspan="7" class="text-center text-muted py-4">No lockers found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $lockers->links() }}
            </div>
        </div>
    </div>
@endsection
