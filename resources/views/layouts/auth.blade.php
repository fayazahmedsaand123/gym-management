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
            <div>
                <div class="auth-brand-logo">
                    <span class="brand-mark"><i class="bi bi-lightning-charge-fill"></i></span>
                    <span>GYM<span style="color: var(--gym-accent);">CORE</span></span>
                </div>

                <div class="mt-5 pt-4">
                    <h2 class="auth-headline">Run your gym like a <span>premium business.</span></h2>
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
            <div class="auth-card">
                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
