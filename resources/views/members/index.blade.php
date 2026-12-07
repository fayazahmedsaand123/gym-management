@extends('layouts.app')

@section('title', 'Members')
@section('subtitle', 'Manage member profiles, memberships and renewals.')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Members</li>
@endsection

@section('actions')
    @can('permission', 'members.create')
        <a href="{{ route('members.create') }}" class="btn btn-accent btn-sm">
            <i class="bi bi-person-plus me-1"></i> Add Member
        </a>
    @endcan
@endsection

@section('content')
    <x-module-hero
        image="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=1400"
        eyebrow="Member community"
        title="Your community, in one place."
        text="Profiles, plans, renewals and relationships that keep members coming back."
    />

    <div class="card">
        <div class="card-body p-4">
            <form method="GET" action="{{ route('members.index') }}" class="row g-2 align-items-end mb-4">
                <div class="col-12 col-lg-4">
                    <label for="search" class="form-label">Search</label>
                    <input id="search" type="text" name="search" value="{{ $search }}" class="form-control"
                           placeholder="Name, code, phone or email">
                </div>
                <div class="col-6 col-lg-2">
                    <label for="plan_id" class="form-label">Plan</label>
                    <select id="plan_id" name="plan_id" class="form-select">
                        <option value="">All plans</option>
                        @foreach ($plans as $plan)
                            <option value="{{ $plan->id }}" @selected($planId === $plan->id)>{{ $plan->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-lg-2">
                    <label for="status" class="form-label">Status</label>
                    <select id="status" name="status" class="form-select">
                        <option value="">All statuses</option>
                        <option value="active" @selected($status === 'active')>Active</option>
                        <option value="inactive" @selected($status === 'inactive')>Inactive</option>
                        <option value="expired" @selected($status === 'expired')>Expired</option>
                    </select>
                </div>
                <div class="col-6 col-lg-2">
                    <label for="gender" class="form-label">Gender</label>
                    <select id="gender" name="gender" class="form-select">
                        <option value="">All genders</option>
                        <option value="male" @selected($gender === 'male')>Male</option>
                        <option value="female" @selected($gender === 'female')>Female</option>
                        <option value="other" @selected($gender === 'other')>Other</option>
                    </select>
                </div>
                <div class="col-6 col-lg-2 d-flex gap-2">
                    <button type="submit" class="btn btn-dark-soft flex-fill">
                        <i class="bi bi-funnel me-1"></i> Filter
                    </button>
                    <a href="{{ route('members.index') }}" class="btn btn-light">Reset</a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-clean align-middle">
                    <thead>
                        <tr>
                            <th>Member</th>
                            <th>Contact</th>
                            <th>Current Plan</th>
                            <th>Expiry</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($members as $member)
                            @php($current = $member->currentMembership)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="avatar-circle">
                                            @if ($member->photo_url)
                                                <img src="{{ $member->photo_url }}" alt="{{ $member->full_name }}">
                                            @else
                                                {{ str($member->full_name)->substr(0, 1)->upper() }}
                                            @endif
                                        </span>
                                        <div>
                                            <a href="{{ route('members.show', $member) }}" class="fw-semibold text-dark">
                                                {{ $member->full_name }}
                                            </a>
                                            <div class="text-muted small">{{ $member->member_code }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="small">{{ $member->phone }}</div>
                                    <div class="text-muted small">{{ $member->email ?: 'No email' }}</div>
                                </td>
                                <td>
                                    @if ($current?->plan)
                                        <div class="small fw-semibold">{{ $current->plan->name }}</div>
                                        <div class="text-muted small">{{ $current->plan->duration_days }} days</div>
                                    @else
                                        <span class="text-muted small">No active plan</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($current)
                                        <div class="small">{{ $current->end_date->format('d M Y') }}</div>
                                        @php($daysLeft = (int) today()->diffInDays($current->end_date, false))
                                        <span class="small {{ $daysLeft <= 7 ? 'text-danger fw-semibold' : 'text-muted' }}">
                                            {{ $daysLeft === 0 ? 'Expires today' : $daysLeft.' days left' }}
                                        </span>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($member->status === 'active')
                                        <span class="badge-soft badge-soft-success">Active</span>
                                    @elseif ($member->status === 'expired')
                                        <span class="badge-soft badge-soft-warning">Expired</span>
                                    @else
                                        <span class="badge-soft badge-soft-muted">Inactive</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('members.show', $member) }}" class="btn btn-sm btn-light" title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        @can('permission', 'members.update')
                                            <a href="{{ route('members.edit', $member) }}" class="btn btn-sm btn-light" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="{{ route('members.renew', $member) }}" class="btn btn-sm btn-light" title="Renew">
                                                <i class="bi bi-arrow-repeat"></i>
                                            </a>
                                        @endcan
                                        <a href="{{ route('members.card', $member) }}" class="btn btn-sm btn-light" title="Member card" target="_blank">
                                            <i class="bi bi-person-vcard"></i>
                                        </a>
                                        @can('permission', 'members.delete')
                                            <form method="POST" action="{{ route('members.destroy', $member) }}"
                                                  onsubmit="return confirm('Delete this member?');">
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
                                <td colspan="6" class="text-center text-muted py-4">No members found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $members->links() }}
            </div>
        </div>
    </div>
@endsection
