@extends('layouts.app')

@section('title', $equipment->name)
@section('subtitle', 'Equipment details, condition and maintenance history.')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('equipment.index') }}">Equipment</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ $equipment->name }}</li>
@endsection

@section('actions')
    @can('permission', 'equipment.update')
        <a href="{{ route('equipment.edit', $equipment) }}" class="btn btn-accent btn-sm">
            <i class="bi bi-pencil me-1"></i> Edit Equipment
        </a>
    @endcan
    @can('permission', 'equipment.delete')
        <form method="POST" action="{{ route('equipment.destroy', $equipment) }}"
              onsubmit="return confirm('Delete this equipment?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-light btn-sm text-danger">
                <i class="bi bi-trash me-1"></i> Delete
            </button>
        </form>
    @endcan
@endsection

@section('content')
    <div class="card mb-3 overflow-hidden">
        <div class="media-banner">
            <img src="{{ $equipment->image_url ?: 'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?w=1400' }}" alt="{{ $equipment->name }}">
        </div>
        <div class="card-body p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <h2 class="hero-title mb-0">{{ $equipment->name }}</h2>
                        @if ($equipment->status === 'available')
                            <span class="badge-soft badge-soft-success">Available</span>
                        @elseif ($equipment->status === 'maintenance')
                            <span class="badge-soft badge-soft-warning">Maintenance</span>
                        @elseif ($equipment->status === 'retired')
                            <span class="badge-soft badge-soft-muted">Retired</span>
                        @else
                            <span class="badge-soft badge-soft-success">In use</span>
                        @endif
                    </div>
                    <div class="text-muted small">
                        <span class="me-3"><i class="bi bi-upc-scan me-1"></i>{{ $equipment->equipment_code }}</span>
                        <span class="me-3"><i class="bi bi-tag me-1"></i>{{ $equipment->category }}</span>
                        <span class="me-3"><i class="bi bi-geo-alt me-1"></i>{{ $equipment->location ?: 'No location' }}</span>
                        <span><i class="bi bi-boxes me-1"></i>{{ $equipment->quantity }} unit(s)</span>
                    </div>
                    @if ($equipment->notes)
                        <p class="text-muted small mt-2 mb-0" style="max-width: 620px;">{{ $equipment->notes }}</p>
                    @endif
                </div>

                <div class="text-end">
                    <div class="plan-price mb-0">
                        {{ config('gym.currency_symbol') }}{{ number_format((float) $equipment->purchase_price, 0) }}
                    </div>
                    <div class="text-muted small">purchase price</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-wrench-adjustable"></i></span>
                    <span class="stat-label">Maintenance records</span>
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
                <div class="stat-value">{{ config('gym.currency_symbol') }}{{ number_format($stats['maintenance_cost'], 0) }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-calendar-check"></i></span>
                    <span class="stat-label">Last serviced</span>
                </div>
                <div class="stat-value fs-5">{{ $stats['last_maintenance']?->format('d M Y') ?? 'Not yet' }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-calendar-event"></i></span>
                    <span class="stat-label">Next maintenance</span>
                </div>
                <div class="stat-value fs-5">{{ $stats['next_maintenance']?->format('d M Y') ?? 'Not scheduled' }}</div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-12 col-xl-4">
            <div class="card mb-3">
                <div class="card-body p-4">
                    <h3 class="chart-title mb-3">Equipment details</h3>
                    <dl class="row mb-0 small">
                        <dt class="col-5 text-muted fw-normal">Condition</dt>
                        <dd class="col-7 fw-semibold">{{ \App\Models\Equipment::CONDITIONS[$equipment->condition] ?? $equipment->condition }}</dd>

                        <dt class="col-5 text-muted fw-normal">Brand</dt>
                        <dd class="col-7">{{ $equipment->brand ?: '-' }}</dd>

                        <dt class="col-5 text-muted fw-normal">Purchased</dt>
                        <dd class="col-7">{{ $equipment->purchase_date?->format('d M Y') ?? '-' }}</dd>

                        <dt class="col-5 text-muted fw-normal">Category</dt>
                        <dd class="col-7">{{ $equipment->category }}</dd>

                        <dt class="col-5 text-muted fw-normal">Location</dt>
                        <dd class="col-7">{{ $equipment->location ?: '-' }}</dd>
                    </dl>
                </div>
            </div>

            @can('permission', 'equipment.update')
                <div class="card">
                    <div class="card-body p-4">
                        <h3 class="chart-title mb-3">Log maintenance</h3>
                        <form method="POST" action="{{ route('equipment.maintenance.store') }}">
                            @csrf
                            <input type="hidden" name="equipment_id" value="{{ $equipment->id }}">

                            <div class="mb-3">
                                <label for="maintenance_date" class="form-label">Date</label>
                                <input id="maintenance_date" type="date" name="maintenance_date"
                                       value="{{ old('maintenance_date', today()->toDateString()) }}"
                                       class="form-control @error('maintenance_date') is-invalid @enderror" required>
                                @error('maintenance_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="type" class="form-label">Type</label>
                                <select id="type" name="type" class="form-select @error('type') is-invalid @enderror" required>
                                    @foreach (\App\Models\EquipmentMaintenance::TYPES as $value => $label)
                                        <option value="{{ $value }}" @selected(old('type', 'routine') === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                @error('type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row g-2">
                                <div class="col-6">
                                    <label for="cost" class="form-label">Cost</label>
                                    <input id="cost" type="number" name="cost" min="0" step="0.01"
                                           value="{{ old('cost') }}"
                                           class="form-control @error('cost') is-invalid @enderror">
                                    @error('cost')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-6">
                                    <label for="next_due_date" class="form-label">Next due</label>
                                    <input id="next_due_date" type="date" name="next_due_date"
                                           value="{{ old('next_due_date') }}"
                                           class="form-control @error('next_due_date') is-invalid @enderror">
                                    @error('next_due_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-3 mt-3">
                                <label for="vendor" class="form-label">Vendor / technician</label>
                                <input id="vendor" type="text" name="vendor" value="{{ old('vendor') }}"
                                       class="form-control @error('vendor') is-invalid @enderror">
                                @error('vendor')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">Work performed</label>
                                <textarea id="description" name="description" rows="3"
                                          class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-accent w-100">
                                <i class="bi bi-check2 me-1"></i> Add Record
                            </button>
                        </form>
                    </div>
                </div>
            @endcan
        </div>

        <div class="col-12 col-xl-8">
            <div class="card">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h3 class="chart-title mb-0">Maintenance history</h3>
                        <a href="{{ route('equipment.maintenance') }}" class="btn btn-light btn-sm">
                            All records <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-clean align-middle">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Type</th>
                                    <th>Details</th>
                                    <th>Cost</th>
                                    <th>Next due</th>
                                    <th>By</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($equipment->maintenanceRecords as $record)
                                    <tr>
                                        <td class="small">{{ $record->maintenance_date?->format('d M Y') ?? '-' }}</td>
                                        <td>
                                            @if ($record->type === 'repair')
                                                <span class="badge-soft badge-soft-danger">Repair</span>
                                            @elseif ($record->type === 'inspection')
                                                <span class="badge-soft badge-soft-warning">Inspection</span>
                                            @else
                                                <span class="badge-soft badge-soft-success">Routine</span>
                                            @endif
                                        </td>
                                        <td class="small">
                                            <div class="fw-semibold">{{ $record->vendor ?: 'No vendor' }}</div>
                                            <div class="text-muted">{{ \Illuminate\Support\Str::limit($record->description, 70) ?: 'No notes' }}</div>
                                        </td>
                                        <td class="small">{{ config('gym.currency_symbol') }}{{ number_format((float) $record->cost, 0) }}</td>
                                        <td class="small">{{ $record->next_due_date?->format('d M Y') ?? '-' }}</td>
                                        <td class="small">{{ $record->performer?->name ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">No maintenance recorded yet.</td>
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
