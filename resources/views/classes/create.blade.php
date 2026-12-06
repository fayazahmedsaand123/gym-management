@extends('layouts.app')

@section('title', 'Add Gym Class')
@section('subtitle', 'Create a class type, then add weekly sessions.')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('classes.index') }}">Gym Classes</a></li>
    <li class="breadcrumb-item active" aria-current="page">Add Class</li>
@endsection

@section('actions')
    <a href="{{ route('classes.index') }}" class="btn btn-light btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
@endsection

@section('content')
    <div class="card">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('classes.store') }}" novalidate>
                @csrf
                @include('classes._form', ['gymClass' => null])

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-accent">
                        <i class="bi bi-check2 me-1"></i> Create Class
                    </button>
                    <a href="{{ route('classes.index') }}" class="btn btn-light">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
