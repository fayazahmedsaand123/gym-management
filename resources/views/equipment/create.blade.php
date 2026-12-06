@extends('layouts.app')

@section('title', 'Add Equipment')
@section('subtitle', 'Register gym equipment and its maintenance schedule.')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('equipment.index') }}">Equipment</a></li>
    <li class="breadcrumb-item active" aria-current="page">Add Equipment</li>
@endsection

@section('actions')
    <a href="{{ route('equipment.index') }}" class="btn btn-light btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
@endsection

@section('content')
    <div class="card">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('equipment.store') }}" novalidate>
                @csrf
                @include('equipment._form', ['equipment' => null])

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-accent">
                        <i class="bi bi-check2 me-1"></i> Add Equipment
                    </button>
                    <a href="{{ route('equipment.index') }}" class="btn btn-light">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
