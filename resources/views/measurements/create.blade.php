@extends('layouts.app')

@section('title', 'Record Measurement')
@section('subtitle', 'Capture weight, BMI and body circumference measurements.')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('measurements.index') }}">Body Measurements</a></li>
    <li class="breadcrumb-item active" aria-current="page">Record Measurement</li>
@endsection

@section('actions')
    <a href="{{ route('measurements.index') }}" class="btn btn-light btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
@endsection

@section('content')
    <div class="card">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('measurements.store') }}" novalidate>
                @csrf
                @include('measurements._form', ['measurement' => null])

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-accent">
                        <i class="bi bi-check2 me-1"></i> Save Measurement
                    </button>
                    <a href="{{ route('measurements.index') }}" class="btn btn-light">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
