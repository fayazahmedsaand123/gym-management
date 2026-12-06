@extends('layouts.app')

@section('title', 'Edit Expense')
@section('subtitle', 'Update expense '.$expense->expense_code.'.')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('expenses.index') }}">Expenses</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ $expense->expense_code }}</li>
@endsection

@section('actions')
    <a href="{{ route('expenses.index') }}" class="btn btn-light btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
@endsection

@section('content')
    <div class="card">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('expenses.update', $expense) }}" enctype="multipart/form-data" novalidate>
                @csrf
                @method('PUT')

                @include('expenses._form')

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-accent">
                        <i class="bi bi-check2-circle me-1"></i> Update Expense
                    </button>
                    <a href="{{ route('expenses.index') }}" class="btn btn-light">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
