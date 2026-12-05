@extends('layouts.app')

@section('title', 'Add Membership Plan')
@section('subtitle', 'Create a new plan with pricing and benefits.')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('membership-plans.index') }}">Membership Plans</a></li>
    <li class="breadcrumb-item active" aria-current="page">Add Plan</li>
@endsection

@section('actions')
    <a href="{{ route('membership-plans.index') }}" class="btn btn-light btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
@endsection

@section('content')
    <div class="card">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('membership-plans.store') }}" novalidate>
                @csrf
                @include('membership-plans._form', ['plan' => null])

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-accent">
                        <i class="bi bi-check2 me-1"></i> Create Plan
                    </button>
                    <a href="{{ route('membership-plans.index') }}" class="btn btn-light">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
