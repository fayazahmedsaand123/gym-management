@extends('layouts.app')

@section('title', 'Edit Training Package')
@section('subtitle', 'Update pricing and session details for '.$package->name.'.')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('training-packages.index') }}">Training Packages</a></li>
    <li class="breadcrumb-item"><a href="{{ route('training-packages.show', $package) }}">{{ $package->name }}</a></li>
    <li class="breadcrumb-item active" aria-current="page">Edit</li>
@endsection

@section('actions')
    <a href="{{ route('training-packages.show', $package) }}" class="btn btn-light btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
@endsection

@section('content')
    <div class="card">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('training-packages.update', $package) }}" novalidate>
                @csrf
                @method('PUT')
                @include('training-packages._form', ['package' => $package])

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-accent">
                        <i class="bi bi-check2 me-1"></i> Save Changes
                    </button>
                    <a href="{{ route('training-packages.show', $package) }}" class="btn btn-light">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
