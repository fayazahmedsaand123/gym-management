@extends('layouts.auth')

@section('title', 'Sign In')

@section('content')
    <div class="d-lg-none mb-4">
        <div class="auth-brand-logo" style="color: var(--gym-text);">
            @if ($brandLogoUrl ?? null)
                <img src="{{ $brandLogoUrl }}" alt="{{ config('gym.name') }}" class="brand-logo-img">
            @else
                <span class="brand-mark"><i class="bi bi-lightning-charge-fill"></i></span>
            @endif
            <span>{{ config('gym.name') }}</span>
        </div>
    </div>

    <h1 class="mb-1">Welcome back</h1>
    <p class="auth-subtitle mb-4">Sign in to manage your gym operations.</p>

    <div class="summary-box mb-4">
        <div class="small text-muted text-uppercase fw-semibold mb-2">
            <i class="bi bi-shield-lock me-1"></i> Demo credentials
        </div>
        <div class="summary-row"><span>Email</span><strong>admin@gym.test</strong></div>
        <div class="summary-row"><span>Password</span><strong>Admin@12345</strong></div>
    </div>

    @if (session('status'))
        <div class="alert alert-success py-2 small">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login.attempt') }}" novalidate>
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">Email address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                   class="form-control @error('email') is-invalid @enderror"
                   placeholder="you@example.com" required autofocus autocomplete="username">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <div class="input-group has-validation">
                <input id="password" type="password" name="password"
                       class="form-control @error('password') is-invalid @enderror"
                       placeholder="Enter your password" required autocomplete="current-password">
                <button type="button" class="btn btn-light password-toggle" data-password-toggle="password"
                        aria-label="Show password" aria-pressed="false">
                    <i class="bi bi-eye"></i>
                </button>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1" @checked(old('remember'))>
            <label class="form-check-label small" for="remember">Keep me signed in</label>
        </div>

        <button type="submit" class="btn btn-accent w-100 py-2">
            <i class="bi bi-box-arrow-in-right me-1"></i> Sign In
        </button>
    </form>
@endsection
