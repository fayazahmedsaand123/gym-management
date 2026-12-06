@extends('layouts.app')

@section('title', 'New Class Booking')
@section('subtitle', 'Reserve a place for a member in a scheduled class.')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('classes.index') }}">Gym Classes</a></li>
    <li class="breadcrumb-item"><a href="{{ route('bookings.index') }}">Class Bookings</a></li>
    <li class="breadcrumb-item active" aria-current="page">New Booking</li>
@endsection

@section('actions')
    <a href="{{ route('bookings.index') }}" class="btn btn-light btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
@endsection

@section('content')
    <div class="card">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('bookings.store') }}" novalidate>
                @csrf

                <div class="row g-3">
                    <div class="col-md-6">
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
                        @if ($members->isEmpty())
                            <div class="small text-danger mt-1">No active members available.</div>
                        @endif
                    </div>

                    <div class="col-md-6">
                        <label for="class_schedule_id" class="form-label">Class session</label>
                        <select id="class_schedule_id" name="class_schedule_id"
                                class="form-select @error('class_schedule_id') is-invalid @enderror" required>
                            <option value="">Select a session</option>
                            @foreach ($schedules as $schedule)
                                <option value="{{ $schedule->id }}"
                                        @selected((int) old('class_schedule_id', $selectedScheduleId) === $schedule->id)>
                                    {{ $schedule->gymClass->name }} - {{ $schedule->day_name }}
                                    {{ date('h:i A', strtotime($schedule->start_time)) }}
                                    ({{ $schedule->active_bookings_count }}/{{ $schedule->gymClass->capacity }} booked)
                                </option>
                            @endforeach
                        </select>
                        @error('class_schedule_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        @if ($schedules->isEmpty())
                            <div class="small text-danger mt-1">No active class sessions available. Add a weekly session first.</div>
                        @endif
                    </div>

                    <div class="col-12">
                        <div class="summary-box">
                            <div class="d-flex align-items-start gap-2">
                                <i class="bi bi-info-circle text-muted"></i>
                                <p class="mb-0 small text-muted">
                                    If the selected session is already at capacity, the member will be added to the waitlist.
                                    Existing cancelled bookings will be reactivated.
                                </p>
                            </div>
                        </div>
                    </div>

                    @error('booking')
                        <div class="col-12">
                            <div class="alert alert-danger mb-0">{{ $message }}</div>
                        </div>
                    @enderror
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-accent">
                        <i class="bi bi-calendar-check me-1"></i> Confirm Booking
                    </button>
                    <a href="{{ route('bookings.index') }}" class="btn btn-light">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
