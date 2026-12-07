<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sign In') | {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="auth-body">
    <div class="auth-shell">
        <aside class="auth-brand">
            <div class="auth-brand-content">
                <div class="auth-brand-logo">
                    @if ($brandLogoUrl ?? null)
                        <img src="{{ $brandLogoUrl }}" alt="{{ config('gym.name') }}" class="brand-logo-img">
                    @else
                        <span class="brand-mark"><i class="bi bi-lightning-charge-fill"></i></span>
                    @endif
                    <span>{{ config('gym.name') }}</span>
                </div>

                <div class="mt-5 pt-4">
                    <h2 class="auth-headline">Run your gym like a <span>premium business.</span></h2>
                    <p class="auth-brand-copy">Everything you need to manage members, revenue, classes and your team from one beautiful dashboard.</p>
                    <ul class="auth-features mt-4">
                        <li><i class="bi bi-check-circle-fill"></i> Members, memberships and renewals</li>
                        <li><i class="bi bi-check-circle-fill"></i> Attendance, classes and bookings</li>
                        <li><i class="bi bi-check-circle-fill"></i> Payments, expenses and reports</li>
                    </ul>
                </div>
            </div>

            <div class="auth-brand-footer">
                &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
            </div>
        </aside>

        <main class="auth-main">
            <div class="auth-main-inner">
                <div class="auth-mobile-visual d-lg-none">
                    <div>
                        <div class="hero-eyebrow mb-1">{{ config('gym.name') }}</div>
                        <div class="auth-mobile-visual-title">Train hard. <span>Manage smarter.</span></div>
                    </div>
                </div>

                <div class="auth-card">
                    @yield('content')
                </div>
            </div>
        </main>
    </div>
</body>
</html>
