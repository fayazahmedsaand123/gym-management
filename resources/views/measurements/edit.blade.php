@extends('layouts.app')

@section('title', 'Edit Measurement')
@section('subtitle', 'Update a member body measurement record.')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('measurements.index') }}">Body Measurements</a></li>
    <li class="breadcrumb-item active" aria-current="page">Edit Measurement</li>
@endsection

@section('actions')
    <a href="{{ route('measurements.index', ['member_id' => $measurement->member_id]) }}" class="btn btn-light btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
@endsection

@section('content')
    <div class="card">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('measurements.update', $measurement) }}" novalidate>
                @csrf
                @method('PUT')
                @include('measurements._form', ['measurement' => $measurement])

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-accent">
                        <i class="bi bi-check2 me-1"></i> Save Changes
                    </button>
                    <a href="{{ route('measurements.index', ['member_id' => $measurement->member_id]) }}" class="btn btn-light">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
