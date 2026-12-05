@extends('layouts.app')

@section('title', 'Dashboard')
@section('subtitle', 'A quick overview of your gym operations.')

@section('content')
    <div class="row g-3">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label mb-1">Total Members</div>
                        <div class="stat-value">{{ number_format($stats['total_members']) }}</div>
                    </div>
                    <span class="stat-icon"><i class="bi bi-people"></i></span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label mb-1">Active Members</div>
                        <div class="stat-value">{{ number_format($stats['active_members']) }}</div>
                    </div>
                    <span class="stat-icon"><i class="bi bi-person-check"></i></span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label mb-1">Total Trainers</div>
                        <div class="stat-value">{{ number_format($stats['total_trainers']) }}</div>
                    </div>
                    <span class="stat-icon"><i class="bi bi-person-badge"></i></span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label mb-1">Monthly Revenue</div>
                        <div class="stat-value">{{ config('gym.currency_symbol') }} {{ number_format($stats['monthly_revenue'], 2) }}</div>
                    </div>
                    <span class="stat-icon"><i class="bi bi-cash-stack"></i></span>
                </div>
            </div>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-body p-4">
            <h2 class="h5 mb-2">Welcome, {{ auth()->user()->name }}</h2>
            <p class="text-muted mb-0">
                Your workspace is ready. The full dashboard, charts, and business modules are added in the next phases.
            </p>
        </div>
    </div>
@endsection
