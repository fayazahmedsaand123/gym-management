@extends('layouts.app')

@section('title', 'Add Staff')
@section('subtitle', 'Create a staff profile for front desk, operations or support.')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('staff.index') }}">Staff</a></li>
    <li class="breadcrumb-item active" aria-current="page">Add Staff</li>
@endsection

@section('actions')
    <a href="{{ route('staff.index') }}" class="btn btn-light btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
@endsection

@section('content')
    <div class="card">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('staff.store') }}" novalidate>
                @csrf
                @include('staff._form', ['staff' => null])

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-accent">
                        <i class="bi bi-check2 me-1"></i> Create Staff Member
                    </button>
                    <a href="{{ route('staff.index') }}" class="btn btn-light">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
