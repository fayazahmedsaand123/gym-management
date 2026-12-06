@extends('layouts.app')

@section('title', 'Body Measurements')
@section('subtitle', 'Track member weight, BMI and body composition over time.')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Body Measurements</li>
@endsection

@section('actions')
    @can('permission', 'measurements.create')
        <a href="{{ route('measurements.create', ['member_id' => $memberId ?: null]) }}" class="btn btn-accent btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Record Measurement
        </a>
    @endcan
@endsection

@section('content')
    <div class="row g-3 mb-3">
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-activity"></i></span>
                    <span class="stat-label">Measurements</span>
                </div>
                <div class="stat-value">{{ number_format($stats['records']) }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-people"></i></span>
                    <span class="stat-label">Members measured</span>
                </div>
                <div class="stat-value">{{ number_format($stats['members']) }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-speedometer2"></i></span>
                    <span class="stat-label">Average BMI</span>
                </div>
                <div class="stat-value">{{ number_format($stats['bmi'], 1) }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-droplet"></i></span>
                    <span class="stat-label">Average body fat</span>
                </div>
                <div class="stat-value">{{ number_format($stats['body_fat'], 1) }}%</div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-4">
            <form method="GET" action="{{ route('measurements.index') }}" class="row g-2 align-items-end mb-4">
                <div class="col-12 col-lg-3">
                    <label for="search" class="form-label">Search</label>
                    <input id="search" type="text" name="search" value="{{ $search }}" class="form-control"
                           placeholder="Member name, code or phone">
                </div>
                <div class="col-12 col-lg-3">
                    <label for="member_id" class="form-label">Member</label>
                    <select id="member_id" name="member_id" class="form-select">
                        <option value="">All members</option>
                        @foreach ($members as $member)
                            <option value="{{ $member->id }}" @selected($memberId === $member->id)>
                                {{ $member->full_name }} - {{ $member->member_code }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-lg-1">
                    <label for="from" class="form-label">From</label>
                    <input id="from" type="date" name="from" value="{{ $from }}" class="form-control">
                </div>
                <div class="col-6 col-lg-1">
                    <label for="to" class="form-label">To</label>
                    <input id="to" type="date" name="to" value="{{ $to }}" class="form-control">
                </div>
                <div class="col-6 col-lg-2 d-flex gap-2">
                    <button type="submit" class="btn btn-dark-soft w-100" title="Filter">
                        <i class="bi bi-funnel"></i>
                    </button>
                    <a href="{{ route('measurements.index') }}" class="btn btn-light" title="Reset">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-clean align-middle">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Member</th>
                            <th>Weight</th>
                            <th>BMI</th>
                            <th>Body fat</th>
                            <th>Waist</th>
                            <th>Recorded by</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($measurements as $measurement)
                            <tr>
                                <td class="small">{{ $measurement->measurement_date?->format('d M Y') ?? '-' }}</td>
                                <td>
                                    @if ($measurement->member)
                                        <a href="{{ route('members.show', $measurement->member) }}" class="fw-semibold text-dark">
                                            {{ $measurement->member->full_name }}
                                        </a>
                                        <div class="text-muted small">{{ $measurement->member->member_code }}</div>
                                    @else
                                        <span class="text-muted">Deleted member</span>
                                    @endif
                                </td>
                                <td class="small">{{ number_format((float) $measurement->weight_kg, 1) }} kg</td>
                                <td>
                                    <div class="fw-semibold">{{ number_format((float) $measurement->bmi, 1) }}</div>
                                    @if ($measurement->bmiCategory())
                                        <span class="badge-soft {{ $measurement->bmiCategory() === 'Normal' ? 'badge-soft-success' : ($measurement->bmiCategory() === 'Underweight' ? 'badge-soft-warning' : 'badge-soft-danger') }}">
                                            {{ $measurement->bmiCategory() }}
                                        </span>
                                    @endif
                                </td>
                                <td class="small">{{ $measurement->body_fat_percentage !== null ? number_format((float) $measurement->body_fat_percentage, 1).'%' : '-' }}</td>
                                <td class="small">{{ $measurement->waist_cm !== null ? number_format((float) $measurement->waist_cm, 1).' cm' : '-' }}</td>
                                <td class="small">{{ $measurement->recorder?->name ?? '-' }}</td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        @can('permission', 'measurements.update')
                                            <a href="{{ route('measurements.edit', $measurement) }}" class="btn btn-sm btn-light" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        @endcan
                                        @can('permission', 'measurements.delete')
                                            <form method="POST" action="{{ route('measurements.destroy', $measurement) }}"
                                                  onsubmit="return confirm('Delete this measurement record?');">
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
                                <td colspan="8" class="text-center text-muted py-4">No body measurements found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $measurements->links() }}
            </div>
        </div>
    </div>
@endsection
