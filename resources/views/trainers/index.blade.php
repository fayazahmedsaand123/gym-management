@extends('layouts.app')

@section('title', 'Trainers')
@section('subtitle', 'Manage trainer profiles, specializations and assignments.')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Trainers</li>
@endsection

@section('actions')
    @can('permission', 'trainers.create')
        <a href="{{ route('trainers.create') }}" class="btn btn-accent btn-sm">
            <i class="bi bi-person-plus me-1"></i> Add Trainer
        </a>
    @endcan
@endsection

@section('content')
    <x-module-hero
        image="https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?w=1400"
        eyebrow="Coaching team"
        title="Expert coaching, stronger results."
        text="Meet the trainers and packages powering member progress every day."
    />

    <div class="card">
        <div class="card-body p-4">
            <form method="GET" action="{{ route('trainers.index') }}" class="row g-2 align-items-end mb-4">
                <div class="col-12 col-lg-5">
                    <label for="search" class="form-label">Search</label>
                    <input id="search" type="text" name="search" value="{{ $search }}" class="form-control"
                           placeholder="Name, code, email, phone or specialization">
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
                    <a href="{{ route('trainers.index') }}" class="btn btn-light w-100">Reset</a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-clean align-middle">
                    <thead>
                        <tr>
                            <th>Trainer</th>
                            <th>Contact</th>
                            <th>Specialization</th>
                            <th>Experience</th>
                            <th>Active Members</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($trainers as $trainer)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="avatar-circle">
                                            @if ($trainer->photo_url)
                                                <img src="{{ $trainer->photo_url }}" alt="{{ $trainer->full_name }}">
                                            @else
                                                {{ str($trainer->full_name)->substr(0, 1)->upper() }}
                                            @endif
                                        </span>
                                        <div>
                                            <a href="{{ route('trainers.show', $trainer) }}" class="fw-semibold text-dark">
                                                {{ $trainer->full_name }}
                                            </a>
                                            <div class="text-muted small">{{ $trainer->trainer_code }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="small">{{ $trainer->phone }}</div>
                                    <div class="text-muted small">{{ $trainer->email ?: 'No email' }}</div>
                                </td>
                                <td>{{ $trainer->specialization ?: '-' }}</td>
                                <td>{{ $trainer->experience_years !== null ? $trainer->experience_years.' years' : '-' }}</td>
                                <td>
                                    <div class="small fw-semibold">{{ $trainer->active_members_count }}</div>
                                    <div class="text-muted small">{{ $trainer->training_packages_count }} packages</div>
                                </td>
                                <td>
                                    @if ($trainer->status === 'active')
                                        <span class="badge-soft badge-soft-success">Active</span>
                                    @else
                                        <span class="badge-soft badge-soft-muted">Inactive</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('trainers.show', $trainer) }}" class="btn btn-sm btn-light" title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        @can('permission', 'trainers.update')
                                            <a href="{{ route('trainers.edit', $trainer) }}" class="btn btn-sm btn-light" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        @endcan
                                        @can('permission', 'trainers.delete')
                                            <form method="POST" action="{{ route('trainers.destroy', $trainer) }}"
                                                  onsubmit="return confirm('Delete this trainer?');">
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
                                <td colspan="7" class="text-center text-muted py-4">No trainers found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $trainers->links() }}
            </div>
        </div>
    </div>
@endsection
