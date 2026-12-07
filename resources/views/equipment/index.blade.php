@extends('layouts.app')

@section('title', 'Equipment')
@section('subtitle', 'Track gym equipment, condition and maintenance schedules.')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Equipment</li>
@endsection

@section('actions')
    <a href="{{ route('equipment.maintenance') }}" class="btn btn-light btn-sm">
        <i class="bi bi-wrench-adjustable me-1"></i> Maintenance
    </a>
    @can('permission', 'equipment.create')
        <a href="{{ route('equipment.create') }}" class="btn btn-accent btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Add Equipment
        </a>
    @endcan
@endsection

@section('content')
    <x-module-hero
        image="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?w=1400"
        eyebrow="Strength floor"
        title="Keep every machine ready."
        text="Track condition, maintenance and availability across the club."
    />

    <div class="row g-3 mb-3">
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-tools"></i></span>
                    <span class="stat-label">Total equipment</span>
                </div>
                <div class="stat-value">{{ number_format($stats['total']) }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-check2-circle"></i></span>
                    <span class="stat-label">Available</span>
                </div>
                <div class="stat-value">{{ number_format($stats['available']) }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-calendar-check"></i></span>
                    <span class="stat-label">Maintenance due</span>
                </div>
                <div class="stat-value">{{ number_format($stats['due']) }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-exclamation-triangle"></i></span>
                    <span class="stat-label">Out of order</span>
                </div>
                <div class="stat-value">{{ number_format($stats['out_of_order']) }}</div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-4">
            <form method="GET" action="{{ route('equipment.index') }}" class="row g-2 align-items-end mb-4">
                <div class="col-12 col-lg-3">
                    <label for="search" class="form-label">Search</label>
                    <input id="search" type="text" name="search" value="{{ $search }}" class="form-control"
                           placeholder="Code, name, category or location">
                </div>
                <div class="col-6 col-lg-2">
                    <label for="category" class="form-label">Category</label>
                    <select id="category" name="category" class="form-select">
                        <option value="">All categories</option>
                        @foreach ($categories as $categoryOption)
                            <option value="{{ $categoryOption }}" @selected($category === $categoryOption)>{{ $categoryOption }}</option>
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
                <div class="col-6 col-lg-2">
                    <label for="condition" class="form-label">Condition</label>
                    <select id="condition" name="condition" class="form-select">
                        <option value="">All conditions</option>
                        @foreach ($conditions as $value => $label)
                            <option value="{{ $value }}" @selected($condition === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-lg-1">
                    <div class="form-check mt-4">
                        <input class="form-check-input" type="checkbox" id="due" name="due" value="1" @checked($due)>
                        <label class="form-check-label small" for="due">Due</label>
                    </div>
                </div>
                <div class="col-6 col-lg-2 d-flex gap-2">
                    <button type="submit" class="btn btn-dark-soft w-100" title="Filter">
                        <i class="bi bi-funnel"></i>
                    </button>
                    <a href="{{ route('equipment.index') }}" class="btn btn-light" title="Reset">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-clean align-middle">
                    <thead>
                        <tr>
                            <th>Equipment</th>
                            <th>Category</th>
                            <th>Qty</th>
                            <th>Location</th>
                            <th>Condition</th>
                            <th>Next maintenance</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($equipment as $item)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <span class="media-thumb">
                                            @if ($item->image_url)
                                                <img src="{{ $item->image_url }}" alt="{{ $item->name }}">
                                            @else
                                                <i class="bi bi-tools"></i>
                                            @endif
                                        </span>
                                        <div>
                                            <a href="{{ route('equipment.show', $item) }}" class="fw-semibold text-dark">
                                                {{ $item->name }}
                                            </a>
                                            <div class="text-muted small">
                                                {{ $item->equipment_code }}
                                                @if ($item->brand)
                                                    &middot; {{ $item->brand }}
                                                @endif
                                                &middot; {{ $item->maintenance_records_count }} records
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="small">{{ $item->category }}</td>
                                <td class="small">{{ $item->quantity }}</td>
                                <td class="small">{{ $item->location ?: '-' }}</td>
                                <td>
                                    @if ($item->condition === 'new' || $item->condition === 'good')
                                        <span class="badge-soft badge-soft-success">{{ \App\Models\Equipment::CONDITIONS[$item->condition] ?? $item->condition }}</span>
                                    @elseif ($item->condition === 'fair')
                                        <span class="badge-soft badge-soft-warning">Fair</span>
                                    @else
                                        <span class="badge-soft badge-soft-danger">{{ \App\Models\Equipment::CONDITIONS[$item->condition] ?? $item->condition }}</span>
                                    @endif
                                </td>
                                <td class="small">
                                    @if ($item->next_maintenance_date)
                                        <span class="{{ $item->next_maintenance_date->lte(today()) ? 'text-danger fw-semibold' : '' }}">
                                            {{ $item->next_maintenance_date->format('d M Y') }}
                                        </span>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    @if ($item->status === 'available')
                                        <span class="badge-soft badge-soft-success">Available</span>
                                    @elseif ($item->status === 'in_use')
                                        <span class="badge-soft badge-soft-success">In use</span>
                                    @elseif ($item->status === 'maintenance')
                                        <span class="badge-soft badge-soft-warning">Maintenance</span>
                                    @else
                                        <span class="badge-soft badge-soft-muted">Retired</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('equipment.show', $item) }}" class="btn btn-sm btn-light" title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        @can('permission', 'equipment.update')
                                            <a href="{{ route('equipment.edit', $item) }}" class="btn btn-sm btn-light" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        @endcan
                                        @can('permission', 'equipment.delete')
                                            <form method="POST" action="{{ route('equipment.destroy', $item) }}"
                                                  onsubmit="return confirm('Delete this equipment?');">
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
                                <td colspan="8" class="text-center text-muted py-4">No equipment found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $equipment->links() }}
            </div>
        </div>
    </div>
@endsection
