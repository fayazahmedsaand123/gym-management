@extends('layouts.app')

@section('title', 'Edit Equipment')
@section('subtitle', 'Update equipment details, condition and maintenance schedule.')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('equipment.index') }}">Equipment</a></li>
    <li class="breadcrumb-item"><a href="{{ route('equipment.show', $equipment) }}">{{ $equipment->name }}</a></li>
    <li class="breadcrumb-item active" aria-current="page">Edit</li>
@endsection

@section('actions')
    <a href="{{ route('equipment.show', $equipment) }}" class="btn btn-light btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
@endsection

@section('content')
    <div class="card">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('equipment.update', $equipment) }}" novalidate>
                @csrf
                @method('PUT')
                @include('equipment._form', ['equipment' => $equipment])

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-accent">
                        <i class="bi bi-check2 me-1"></i> Save Changes
                    </button>
                    <a href="{{ route('equipment.show', $equipment) }}" class="btn btn-light">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
