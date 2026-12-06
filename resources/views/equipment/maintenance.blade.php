@extends('layouts.app')

@section('title', 'Equipment Maintenance')
@section('subtitle', 'Review service history and upcoming maintenance events.')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('equipment.index') }}">Equipment</a></li>
    <li class="breadcrumb-item active" aria-current="page">Maintenance</li>
@endsection

@section('actions')
    @can('permission', 'equipment.update')
        <button type="button" class="btn btn-accent btn-sm" data-bs-toggle="modal" data-bs-target="#add-maintenance">
            <i class="bi bi-plus-lg me-1"></i> Log Maintenance
        </button>
    @endcan
@endsection

@section('content')
    <div class="row g-3 mb-3">
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-list-check"></i></span>
                    <span class="stat-label">Records</span>
                </div>
                <div class="stat-value">{{ number_format($stats['records']) }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-cash-stack"></i></span>
                    <span class="stat-label">Maintenance cost</span>
                </div>
                <div class="stat-value">{{ config('gym.currency_symbol') }}{{ number_format($stats['cost'], 0) }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-calendar-check"></i></span>
                    <span class="stat-label">Due within 7 days</span>
                </div>
                <div class="stat-value">{{ number_format($stats['due']) }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-tools"></i></span>
                    <span class="stat-label">Repairs</span>
                </div>
                <div class="stat-value">{{ number_format($stats['repairs']) }}</div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-4">
            <form method="GET" action="{{ route('equipment.maintenance') }}" class="row g-2 align-items-end mb-4">
                <div class="col-12 col-lg-4">
                    <label for="search" class="form-label">Search</label>
                    <input id="search" type="text" name="search" value="{{ $search }}" class="form-control"
                           placeholder="Equipment, vendor or work performed">
                </div>
                <div class="col-6 col-lg-2">
                    <label for="type" class="form-label">Type</label>
                    <select id="type" name="type" class="form-select">
                        <option value="">All types</option>
                        @foreach ($types as $value => $label)
                            <option value="{{ $value }}" @selected($type === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-lg-2">
                    <div class="form-check mt-4">
                        <input class="form-check-input" type="checkbox" id="due" name="due" value="1" @checked($due)>
                        <label class="form-check-label small" for="due">Due soon only</label>
                    </div>
                </div>
                <div class="col-6 col-lg-2 d-flex gap-2">
                    <button type="submit" class="btn btn-dark-soft w-100" title="Filter">
                        <i class="bi bi-funnel"></i>
                    </button>
                    <a href="{{ route('equipment.maintenance') }}" class="btn btn-light" title="Reset">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-clean align-middle">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Equipment</th>
                            <th>Type</th>
                            <th>Vendor</th>
                            <th>Cost</th>
                            <th>Next due</th>
                            <th>Performed by</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($maintenance as $record)
                            <tr>
                                <td class="small">{{ $record->maintenance_date?->format('d M Y') ?? '-' }}</td>
                                <td>
                                    @if ($record->equipment)
                                        <a href="{{ route('equipment.show', $record->equipment) }}" class="fw-semibold text-dark">
                                            {{ $record->equipment->name }}
                                        </a>
                                        <div class="text-muted small">{{ $record->equipment->equipment_code }}</div>
                                    @else
                                        <span class="text-muted">Deleted equipment</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($record->type === 'repair')
                                        <span class="badge-soft badge-soft-danger">Repair</span>
                                    @elseif ($record->type === 'inspection')
                                        <span class="badge-soft badge-soft-warning">Inspection</span>
                                    @else
                                        <span class="badge-soft badge-soft-success">Routine</span>
                                    @endif
                                </td>
                                <td class="small">{{ $record->vendor ?: '-' }}</td>
                                <td class="small">{{ config('gym.currency_symbol') }}{{ number_format((float) $record->cost, 0) }}</td>
                                <td class="small">
                                    @if ($record->next_due_date)
                                        <span class="{{ $record->next_due_date->lte(today()) ? 'text-danger fw-semibold' : '' }}">
                                            {{ $record->next_due_date->format('d M Y') }}
                                        </span>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="small">{{ $record->performer?->name ?? '-' }}</td>
                                <td class="text-end">
                                    @can('permission', 'equipment.update')
                                        <div class="d-inline-flex gap-1">
                                            <button type="button" class="btn btn-sm btn-light" title="Edit"
                                                    data-bs-toggle="modal" data-bs-target="#edit-maintenance-{{ $record->id }}">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <form method="POST" action="{{ route('equipment.maintenance.destroy', $record) }}"
                                                  onsubmit="return confirm('Delete this maintenance record?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-light text-danger" title="Delete">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">No maintenance records found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $maintenance->links() }}
            </div>
        </div>
    </div>

    @can('permission', 'equipment.update')
        <div class="modal fade" id="add-maintenance" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <form method="POST" action="{{ route('equipment.maintenance.store') }}">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title">Log maintenance</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            @include('equipment._maintenance_form', ['record' => null])
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-accent">Save Record</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        @foreach ($maintenance as $record)
            <div class="modal fade" id="edit-maintenance-{{ $record->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">
                        <form method="POST" action="{{ route('equipment.maintenance.update', $record) }}">
                            @csrf
                            @method('PUT')
                            <div class="modal-header">
                                <h5 class="modal-title">Edit maintenance record</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                @include('equipment._maintenance_form', ['record' => $record])
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-accent">Save Changes</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    @endcan
@endsection
