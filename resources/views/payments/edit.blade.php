@extends('layouts.app')

@section('title', 'Edit Payment')
@section('subtitle', 'Update payment '.$payment->payment_code.'.')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('payments.index') }}">Payments</a></li>
    <li class="breadcrumb-item"><a href="{{ route('payments.show', $payment) }}">{{ $payment->payment_code }}</a></li>
    <li class="breadcrumb-item active" aria-current="page">Edit</li>
@endsection

@section('actions')
    <a href="{{ route('payments.show', $payment) }}" class="btn btn-light btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
@endsection

@section('content')
    <div class="card">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('payments.update', $payment) }}" novalidate>
                @csrf
                @method('PUT')

                @include('payments._form')

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-accent">
                        <i class="bi bi-check2-circle me-1"></i> Update Payment
                    </button>
                    <a href="{{ route('payments.show', $payment) }}" class="btn btn-light">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
