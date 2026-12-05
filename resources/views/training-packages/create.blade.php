@extends('layouts.app')

@section('title', 'Add Training Package')
@section('subtitle', 'Define a personal training package and its pricing.')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('training-packages.index') }}">Training Packages</a></li>
    <li class="breadcrumb-item active" aria-current="page">Add Package</li>
@endsection

@section('actions')
    <a href="{{ route('training-packages.index') }}" class="btn btn-light btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
@endsection

@section('content')
    <div class="card">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('training-packages.store') }}" novalidate>
                @csrf
                @include('training-packages._form', ['package' => null])

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-accent">
                        <i class="bi bi-check2 me-1"></i> Create Package
                    </button>
                    <a href="{{ route('training-packages.index') }}" class="btn btn-light">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
