@extends('layouts.app')

@section('title', 'Locker '.$locker->locker_number)
@section('subtitle', 'Locker details, current assignment and assignment history.')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('lockers.index') }}">Lockers</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ $locker->locker_number }}</li>
@endsection

@section('actions')
    @can('permission', 'lockers.update')
        @if ($locker->activeAssignment)
            <form method="POST" action="{{ route('locker-assignments.release', $locker->activeAssignment) }}"
                  onsubmit="return confirm('Release this locker assignment?');">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-light btn-sm text-warning">
                    <i class="bi bi-box-arrow-right me-1"></i> Release
                </button>
            </form>
        @endif
        <a href="{{ route('lockers.edit', $locker) }}" class="btn btn-accent btn-sm">
            <i class="bi bi-pencil me-1"></i> Edit Locker
        </a>
    @endcan
    @can('permission', 'lockers.delete')
        <form method="POST" action="{{ route('lockers.destroy', $locker) }}"
              onsubmit="return confirm('Delete this locker?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-light btn-sm text-danger">
                <i class="bi bi-trash me-1"></i> Delete
            </button>
        </form>
    @endcan
@endsection

@section('content')
    <div class="card mb-3">
        <div class="card-body p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <h2 class="hero-title mb-0">Locker {{ $locker->locker_number }}</h2>
                        @if ($locker->status === 'available')
                            <span class="badge-soft badge-soft-success">Available</span>
                        @elseif ($locker->status === 'occupied')
                            <span class="badge-soft badge-soft-warning">Occupied</span>
                        @elseif ($locker->status === 'maintenance')
                            <span class="badge-soft badge-soft-danger">Maintenance</span>
                        @else
                            <span class="badge-soft badge-soft-muted">Reserved</span>
                        @endif
                    </div>
                    <div class="text-muted small">
                        <span class="me-3"><i class="bi bi-geo-alt me-1"></i>{{ $locker->location ?: 'No location' }}</span>
                        <span><i class="bi bi-journal-text me-1"></i>{{ $assignments->count() }} total assignment(s)</span>
                    </div>
                    @if ($locker->notes)
                        <p class="text-muted small mt-2 mb-0" style="max-width: 560px;">{{ $locker->notes }}</p>
                    @endif
                </div>

                <div class="text-end">
                    <div class="plan-price mb-0">
                        {{ $locker->price !== null ? config('gym.currency_symbol').number_format((float) $locker->price, 0) : '-' }}
                    </div>
                    <div class="text-muted small">per rental period</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-12 col-xl-5">
            <div class="card mb-3">
                <div class="card-body p-4">
                    <h3 class="chart-title mb-3">Current assignment</h3>
                    @if ($locker->activeAssignment?->member)
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <span class="avatar-circle">
                                {{ str($locker->activeAssignment->member->full_name)->substr(0, 1)->upper() }}
                            </span>
                            <div>
                                <a href="{{ route('members.show', $locker->activeAssignment->member) }}" class="fw-semibold text-dark">
                                    {{ $locker->activeAssignment->member->full_name }}
                                </a>
                                <div class="text-muted small">
                                    {{ $locker->activeAssignment->member->member_code }}
                                    &middot; {{ $locker->activeAssignment->member->phone }}
                                </div>
                            </div>
                        </div>

                        <dl class="row mb-0 small">
                            <dt class="col-5 text-muted fw-normal">Start date</dt>
                            <dd class="col-7">{{ $locker->activeAssignment->start_date?->format('d M Y') ?? '-' }}</dd>

                            <dt class="col-5 text-muted fw-normal">End date</dt>
                            <dd class="col-7">{{ $locker->activeAssignment->end_date?->format('d M Y') ?? '-' }}</dd>

                            <dt class="col-5 text-muted fw-normal">Price</dt>
                            <dd class="col-7">{{ config('gym.currency_symbol') }}{{ number_format((float) $locker->activeAssignment->price, 0) }}</dd>

                            @if ($locker->activeAssignment->notes)
                                <dt class="col-5 text-muted fw-normal">Notes</dt>
                                <dd class="col-7">{{ $locker->activeAssignment->notes }}</dd>
                            @endif
                        </dl>

                        @can('permission', 'lockers.update')
                            <form method="POST" action="{{ route('locker-assignments.release', $locker->activeAssignment) }}"
                                  class="mt-3" onsubmit="return confirm('Release this locker assignment?');">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-light w-100 text-warning">
                                    <i class="bi bi-box-arrow-right me-1"></i> Release Locker
                                </button>
                            </form>
                        @endcan
                    @else
                        <p class="text-muted small mb-0">This locker is currently unassigned.</p>
                    @endif
                </div>
            </div>

            @can('permission', 'lockers.update')
                @if ($locker->status === 'available')
                    <div class="card" id="assign-locker">
                        <div class="card-body p-4">
                            <h3 class="chart-title mb-3">Assign to member</h3>

                            @if ($members->isEmpty())
                                <div class="alert alert-warning small mb-0">
                                    No active members are available to assign. Add or activate a member first.
                                </div>
                            @else
                                <form method="POST" action="{{ route('lockers.assign') }}">
                                    @csrf
                                    <input type="hidden" name="locker_id" value="{{ $locker->id }}">

                                    <div class="mb-3">
                                        <label for="member_id" class="form-label">Member</label>
                                        <select id="member_id" name="member_id"
                                                class="form-select @error('member_id') is-invalid @enderror" required>
                                            <option value="">Select a member</option>
                                            @foreach ($members as $member)
                                                <option value="{{ $member->id }}" @selected((int) old('member_id') === $member->id)>
                                                    {{ $member->full_name }} - {{ $member->member_code }} ({{ $member->phone }})
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('member_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="row g-2">
                                        <div class="col-6">
                                            <label for="start_date" class="form-label">Start date</label>
                                            <input id="start_date" type="date" name="start_date"
                                                   value="{{ old('start_date', today()->toDateString()) }}"
                                                   class="form-control @error('start_date') is-invalid @enderror" required>
                                            @error('start_date')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-6">
                                            <label for="end_date" class="form-label">End date</label>
                                            <input id="end_date" type="date" name="end_date"
                                                   value="{{ old('end_date', today()->addMonth()->toDateString()) }}"
                                                   class="form-control @error('end_date') is-invalid @enderror" required>
                                            @error('end_date')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="mt-3">
                                        <label for="price" class="form-label">Rental price ({{ config('gym.currency_symbol') }})</label>
                                        <input id="price" type="number" name="price" min="0" step="0.01"
                                               value="{{ old('price', $locker->price) }}"
                                               class="form-control @error('price') is-invalid @enderror" required>
                                        @error('price')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="row g-2 mt-1">
                                        <div class="col-6">
                                            <label for="payment_method" class="form-label">Payment method</label>
                                            <select id="payment_method" name="payment_method"
                                                    class="form-select @error('payment_method') is-invalid @enderror" required>
                                                @foreach (\App\Models\Payment::METHODS as $value => $label)
                                                    <option value="{{ $value }}" @selected(old('payment_method', 'cash') === $value)>{{ $label }}</option>
                                                @endforeach
                                            </select>
                                            @error('payment_method')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-6">
                                            <label for="payment_status" class="form-label">Payment status</label>
                                            <select id="payment_status" name="payment_status"
                                                    class="form-select @error('payment_status') is-invalid @enderror" required>
                                                <option value="paid" @selected(old('payment_status', 'paid') === 'paid')>Paid</option>
                                                <option value="pending" @selected(old('payment_status') === 'pending')>Pending</option>
                                            </select>
                                            @error('payment_status')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="mt-3">
                                        <label for="notes" class="form-label">Notes</label>
                                        <textarea id="notes" name="notes" rows="2"
                                                  class="form-control @error('notes') is-invalid @enderror">{{ old('notes') }}</textarea>
                                        @error('notes')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <button type="submit" class="btn btn-accent w-100 mt-3">
                                        <i class="bi bi-person-plus me-1"></i> Assign Locker
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @endif
            @endcan
        </div>

        <div class="col-12 col-xl-7">
            <div class="card">
                <div class="card-body p-4">
                    <h3 class="chart-title mb-3">Assignment history</h3>
                    <div class="table-responsive">
                        <table class="table table-clean align-middle">
                            <thead>
                                <tr>
                                    <th>Member</th>
                                    <th>Period</th>
                                    <th>Price</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($assignments as $assignment)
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
                                        <td class="small">
                                            {{ $assignment->start_date?->format('d M Y') ?? '-' }}
                                            <i class="bi bi-arrow-right mx-1"></i>
                                            {{ $assignment->end_date?->format('d M Y') ?? '-' }}
                                        </td>
                                        <td class="small">{{ config('gym.currency_symbol') }}{{ number_format((float) $assignment->price, 0) }}</td>
                                        <td>
                                            @if ($assignment->status === 'active')
                                                <span class="badge-soft badge-soft-success">Active</span>
                                            @elseif ($assignment->status === 'expired')
                                                <span class="badge-soft badge-soft-warning">Expired</span>
                                            @else
                                                <span class="badge-soft badge-soft-muted">Released</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">No assignments yet.</td>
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
