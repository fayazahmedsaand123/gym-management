@extends('layouts.app')

@section('title', 'Add Trainer')
@section('subtitle', 'Create a trainer profile and assign their details.')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('trainers.index') }}">Trainers</a></li>
    <li class="breadcrumb-item active" aria-current="page">Add Trainer</li>
@endsection

@section('actions')
    <a href="{{ route('trainers.index') }}" class="btn btn-light btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
@endsection

@section('content')
    <div class="card">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('trainers.store') }}" enctype="multipart/form-data" novalidate>
                @csrf
                @include('trainers._form', ['trainer' => null])

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-accent">
                        <i class="bi bi-check2 me-1"></i> Create Trainer
                    </button>
                    <a href="{{ route('trainers.index') }}" class="btn btn-light">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
