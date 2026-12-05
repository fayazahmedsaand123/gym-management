@extends('layouts.app')

@section('title', 'User Accounts')
@section('subtitle', 'Create, activate and manage system users.')

@section('actions')
    @can('permission', 'users.create')
        <a href="{{ route('users.create') }}" class="btn btn-accent btn-sm">
            <i class="bi bi-person-plus me-1"></i> Add User
        </a>
    @endcan
@endsection

@section('content')
    <div class="card">
        <div class="card-body p-4">
            <form method="GET" action="{{ route('users.index') }}" class="row g-2 align-items-end mb-4">
                <div class="col-12 col-md-5">
                    <label for="search" class="form-label">Search</label>
                    <input id="search" type="text" name="search" value="{{ $search }}" class="form-control"
                           placeholder="Name, email or phone">
                </div>
                <div class="col-6 col-md-3">
                    <label for="status" class="form-label">Status</label>
                    <select id="status" name="status" class="form-select">
                        <option value="">All statuses</option>
                        <option value="active" @selected($status === 'active')>Active</option>
                        <option value="inactive" @selected($status === 'inactive')>Inactive</option>
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <button type="submit" class="btn btn-dark-soft w-100">
                        <i class="bi bi-funnel me-1"></i> Filter
                    </button>
                </div>
                <div class="col-12 col-md-2">
                    <a href="{{ route('users.index') }}" class="btn btn-light w-100">Reset</a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-clean align-middle">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Role</th>
                            <th>Phone</th>
                            <th>Status</th>
                            <th>Last Login</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="avatar-circle">
                                            @if ($user->avatar)
                                                <img src="{{ asset('storage/'.$user->avatar) }}" alt="{{ $user->name }}">
                                            @else
                                                {{ str($user->name)->substr(0, 1)->upper() }}
                                            @endif
                                        </span>
                                        <div>
                                            <div class="fw-semibold">{{ $user->name }}</div>
                                            <div class="text-muted small">{{ $user->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $user->role?->name ?? 'No role' }}</td>
                                <td>{{ $user->phone ?: '-' }}</td>
                                <td>
                                    @if ($user->status === 'active')
                                        <span class="badge-soft badge-soft-success">Active</span>
                                    @else
                                        <span class="badge-soft badge-soft-danger">Inactive</span>
                                    @endif
                                </td>
                                <td class="text-muted small">{{ $user->last_login_at?->format('d M Y, h:i A') ?? 'Never' }}</td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        @can('permission', 'users.update')
                                            <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-light" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            @if ($user->id !== auth()->id())
                                                <form method="POST" action="{{ route('users.status', $user) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn btn-sm btn-light"
                                                            title="{{ $user->status === 'active' ? 'Deactivate' : 'Activate' }}">
                                                        <i class="bi {{ $user->status === 'active' ? 'bi-pause-circle' : 'bi-play-circle' }}"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        @endcan

                                        @can('permission', 'users.delete')
                                            @if ($user->id !== auth()->id())
                                                <form method="POST" action="{{ route('users.destroy', $user) }}"
                                                      onsubmit="return confirm('Delete this user account?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-light text-danger" title="Delete">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">No users found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $users->links() }}
            </div>
        </div>
    </div>
@endsection
