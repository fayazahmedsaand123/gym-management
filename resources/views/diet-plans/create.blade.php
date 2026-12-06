@extends('layouts.app')

@section('title', 'Add Diet Plan')
@section('subtitle', 'Create a member diet plan and nutrition targets.')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('diet-plans.index') }}">Diet Plans</a></li>
    <li class="breadcrumb-item active" aria-current="page">Add Diet Plan</li>
@endsection

@section('actions')
    <a href="{{ route('diet-plans.index') }}" class="btn btn-light btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
@endsection

@section('content')
    <div class="card">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('diet-plans.store') }}" novalidate>
                @csrf
                @include('diet-plans._form', ['dietPlan' => null])

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-accent">
                        <i class="bi bi-check2 me-1"></i> Create Diet Plan
                    </button>
                    <a href="{{ route('diet-plans.index') }}" class="btn btn-light">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
