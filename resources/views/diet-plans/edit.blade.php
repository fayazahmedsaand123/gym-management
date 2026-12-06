@extends('layouts.app')

@section('title', 'Edit Diet Plan')
@section('subtitle', 'Update plan details and nutrition targets.')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('diet-plans.index') }}">Diet Plans</a></li>
    <li class="breadcrumb-item"><a href="{{ route('diet-plans.show', $dietPlan) }}">{{ $dietPlan->name }}</a></li>
    <li class="breadcrumb-item active" aria-current="page">Edit</li>
@endsection

@section('actions')
    <a href="{{ route('diet-plans.show', $dietPlan) }}" class="btn btn-light btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
@endsection

@section('content')
    <div class="card">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('diet-plans.update', $dietPlan) }}" novalidate>
                @csrf
                @method('PUT')
                @include('diet-plans._form', ['dietPlan' => $dietPlan])

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-accent">
                        <i class="bi bi-check2 me-1"></i> Save Changes
                    </button>
                    <a href="{{ route('diet-plans.show', $dietPlan) }}" class="btn btn-light">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
