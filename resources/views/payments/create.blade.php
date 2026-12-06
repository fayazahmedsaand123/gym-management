@extends('layouts.app')

@section('title', 'Add Payment')
@section('subtitle', 'Record a member payment or outstanding due.')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('payments.index') }}">Payments</a></li>
    <li class="breadcrumb-item active" aria-current="page">Add Payment</li>
@endsection

@section('actions')
    <a href="{{ route('payments.index') }}" class="btn btn-light btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
@endsection

@section('content')
    <div class="card">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('payments.store') }}" novalidate>
                @csrf

                @include('payments._form')

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-accent">
                        <i class="bi bi-check2-circle me-1"></i> Save Payment
                    </button>
                    <a href="{{ route('payments.index') }}" class="btn btn-light">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
