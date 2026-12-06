@extends('layouts.app')

@section('title', 'Edit Attendance')
@section('subtitle', 'Update check-in details for '.$attendance->attendee_name.'.')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('attendance.index') }}">Attendance</a></li>
    <li class="breadcrumb-item active" aria-current="page">Edit Attendance</li>
@endsection

@section('actions')
    <a href="{{ route('attendance.index', ['date' => $attendance->attendance_date?->toDateString()]) }}" class="btn btn-light btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
@endsection

@section('content')
    <div class="card">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('attendance.update', $attendance) }}" novalidate>
                @csrf
                @method('PUT')

                @include('attendance._form')

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-accent">
                        <i class="bi bi-check2-circle me-1"></i> Update Attendance
                    </button>
                    <a href="{{ route('attendance.index', ['date' => $attendance->attendance_date?->toDateString()]) }}" class="btn btn-light">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
