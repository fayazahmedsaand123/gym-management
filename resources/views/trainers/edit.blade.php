@extends('layouts.app')

@section('title', 'Edit Trainer')
@section('subtitle', 'Update the profile details for '.$trainer->full_name.'.')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('trainers.index') }}">Trainers</a></li>
    <li class="breadcrumb-item"><a href="{{ route('trainers.show', $trainer) }}">{{ $trainer->full_name }}</a></li>
    <li class="breadcrumb-item active" aria-current="page">Edit</li>
@endsection

@section('actions')
    <a href="{{ route('trainers.show', $trainer) }}" class="btn btn-light btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
@endsection

@section('content')
    <div class="card">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('trainers.update', $trainer) }}" enctype="multipart/form-data" novalidate>
                @csrf
                @method('PUT')
                @include('trainers._form', ['trainer' => $trainer])

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-accent">
                        <i class="bi bi-check2 me-1"></i> Save Changes
                    </button>
                    <a href="{{ route('trainers.show', $trainer) }}" class="btn btn-light">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
