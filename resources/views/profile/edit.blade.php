@extends('layouts.app')

@section('title', 'My Profile')
@section('subtitle', 'Manage your account information and password.')

@section('content')
    <div class="row g-4">
        <div class="col-12 col-xl-7">
            <div class="card h-100">
                <div class="card-body p-4">
                    <h2 class="h6 mb-1">Profile information</h2>
                    <p class="text-muted small mb-4">Update your name, email and contact details.</p>

                    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" novalidate>
                        @csrf
                        @method('PATCH')

                        <div class="d-flex align-items-center gap-3 mb-4">
                            <span class="avatar-circle" style="width: 64px; height: 64px; font-size: 1.4rem;">
                                @if ($user->avatar)
                                    <img src="{{ asset('storage/'.$user->avatar) }}" alt="{{ $user->name }}">
                                @else
                                    {{ str($user->name)->substr(0, 1)->upper() }}
                                @endif
                            </span>
                            <div class="flex-grow-1">
                                <label for="avatar" class="form-label mb-1">Profile photo</label>
                                <input id="avatar" type="file" name="avatar" accept="image/*"
                                       class="form-control form-control-sm @error('avatar') is-invalid @enderror">
                                @error('avatar')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label">Full name</label>
                                <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}"
                                       class="form-control @error('name') is-invalid @enderror" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label">Email address</label>
                                <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}"
                                       class="form-control @error('email') is-invalid @enderror" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="phone" class="form-label">Phone number</label>
                                <input id="phone" type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                                       class="form-control @error('phone') is-invalid @enderror">
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Role</label>
                                <input type="text" class="form-control" value="{{ $user->role?->name ?? 'No role' }}" disabled>
                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-accent">
                                <i class="bi bi-check2 me-1"></i> Save Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-5">
            <div class="card">
                <div class="card-body p-4">
                    <h2 class="h6 mb-1">Change password</h2>
                    <p class="text-muted small mb-4">Use at least 8 characters with letters and numbers.</p>

                    <form method="POST" action="{{ route('profile.password') }}" novalidate>
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="current_password" class="form-label">Current password</label>
                            <input id="current_password" type="password" name="current_password"
                                   class="form-control @error('current_password') is-invalid @enderror" required autocomplete="current-password">
                            @error('current_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">New password</label>
                            <input id="password" type="password" name="password"
                                   class="form-control @error('password') is-invalid @enderror" required autocomplete="new-password">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label">Confirm new password</label>
                            <input id="password_confirmation" type="password" name="password_confirmation"
                                   class="form-control" required autocomplete="new-password">
                        </div>

                        <button type="submit" class="btn btn-dark-soft">
                            <i class="bi bi-shield-lock me-1"></i> Update Password
                        </button>
                    </form>
                </div>
            </div>

            <div class="card mt-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between small mb-2">
                        <span class="text-muted">Account status</span>
                        @if ($user->status === 'active')
                            <span class="badge-soft badge-soft-success">Active</span>
                        @else
                            <span class="badge-soft badge-soft-danger">Inactive</span>
                        @endif
                    </div>
                    <div class="d-flex justify-content-between small">
                        <span class="text-muted">Last login</span>
                        <span>{{ $user->last_login_at?->format('d M Y, h:i A') ?? 'Never' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
