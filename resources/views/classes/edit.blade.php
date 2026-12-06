@extends('layouts.app')

@section('title', 'Edit Gym Class')
@section('subtitle', 'Update the details for '.$gymClass->name.'.')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('classes.index') }}">Gym Classes</a></li>
    <li class="breadcrumb-item"><a href="{{ route('classes.show', $gymClass) }}">{{ $gymClass->name }}</a></li>
    <li class="breadcrumb-item active" aria-current="page">Edit</li>
@endsection

@section('actions')
    <a href="{{ route('classes.show', $gymClass) }}" class="btn btn-light btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
@endsection

@section('content')
    <div class="card">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('classes.update', $gymClass) }}" novalidate>
                @csrf
                @method('PUT')
                @include('classes._form', ['gymClass' => $gymClass])

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-accent">
                        <i class="bi bi-check2 me-1"></i> Save Changes
                    </button>
                    <a href="{{ route('classes.show', $gymClass) }}" class="btn btn-light">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
