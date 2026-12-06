@extends('layouts.app')

@section('title', 'Edit Locker')
@section('subtitle', 'Update locker details, price and availability.')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('lockers.index') }}">Lockers</a></li>
    <li class="breadcrumb-item"><a href="{{ route('lockers.show', $locker) }}">{{ $locker->locker_number }}</a></li>
    <li class="breadcrumb-item active" aria-current="page">Edit</li>
@endsection

@section('actions')
    <a href="{{ route('lockers.show', $locker) }}" class="btn btn-light btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
@endsection

@section('content')
    <div class="card">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('lockers.update', $locker) }}" novalidate>
                @csrf
                @method('PUT')
                @include('lockers._form', ['locker' => $locker])

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-accent">
                        <i class="bi bi-check2 me-1"></i> Save Changes
                    </button>
                    <a href="{{ route('lockers.show', $locker) }}" class="btn btn-light">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
