@extends('layouts.app')

@section('title', 'Record Attendance')
@section('subtitle', 'Add a check-in for a member, trainer or staff member.')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('attendance.index') }}">Attendance</a></li>
    <li class="breadcrumb-item active" aria-current="page">Record Attendance</li>
@endsection

@section('actions')
    <a href="{{ route('attendance.index') }}" class="btn btn-light btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
@endsection

@section('content')
    <div class="card">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('attendance.store') }}" novalidate>
                @csrf

                @include('attendance._form')

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-accent">
                        <i class="bi bi-check2-circle me-1"></i> Save Attendance
                    </button>
                    <a href="{{ route('attendance.index') }}" class="btn btn-light">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
