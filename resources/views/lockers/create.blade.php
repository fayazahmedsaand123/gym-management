@extends('layouts.app')

@section('title', 'Add Locker')
@section('subtitle', 'Register a new locker and its rental price.')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('lockers.index') }}">Lockers</a></li>
    <li class="breadcrumb-item active" aria-current="page">Add Locker</li>
@endsection

@section('actions')
    <a href="{{ route('lockers.index') }}" class="btn btn-light btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
@endsection

@section('content')
    <div class="card">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('lockers.store') }}" novalidate>
                @csrf
                @include('lockers._form', ['locker' => null])

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-accent">
                        <i class="bi bi-check2 me-1"></i> Add Locker
                    </button>
                    <a href="{{ route('lockers.index') }}" class="btn btn-light">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
