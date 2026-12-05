@extends('layouts.auth')

@section('title', 'Reset Password')

@section('content')
    <h1 class="mb-1">Reset password</h1>
    <p class="auth-subtitle mb-4">Choose a new password for your account.</p>

    <form method="POST" action="{{ route('password.store') }}" novalidate>
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div class="mb-3">
            <label for="email" class="form-label">Email address</label>
            <input id="email" type="email" name="email" value="{{ old('email', $email) }}"
                   class="form-control @error('email') is-invalid @enderror"
                   required autocomplete="username">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">New password</label>
            <input id="password" type="password" name="password"
                   class="form-control @error('password') is-invalid @enderror"
                   required autocomplete="new-password">
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label for="password_confirmation" class="form-label">Confirm new password</label>
            <input id="password_confirmation" type="password" name="password_confirmation"
                   class="form-control" required autocomplete="new-password">
        </div>

        <button type="submit" class="btn btn-accent w-100 py-2">
            <i class="bi bi-shield-lock me-1"></i> Reset Password
        </button>
    </form>

    <p class="text-center small mt-4 mb-0">
        <a href="{{ route('login') }}"><i class="bi bi-arrow-left me-1"></i>Back to sign in</a>
    </p>
@endsection
