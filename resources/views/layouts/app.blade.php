<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') | {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="app-shell">
        @include('layouts.partials.sidebar')

        <div class="sidebar-backdrop"></div>

        <div class="app-main">
            <header class="app-topbar">
                <button type="button" class="btn btn-light d-lg-none" data-sidebar-toggle aria-label="Toggle navigation">
                    <i class="bi bi-list"></i>
                </button>

                <div class="flex-grow-1 min-w-0">
                    <h1 class="page-title text-truncate">@yield('title', 'Dashboard')</h1>
                    @hasSection('subtitle')
                        <p class="page-subtitle text-truncate">@yield('subtitle')</p>
                    @endif
                </div>

                <div class="d-flex align-items-center gap-2">
                    @yield('actions')

                    <div class="dropdown">
                        @php($notificationCount = ($layoutNotifications['pending_payments'] ?? 0) + ($layoutNotifications['expiring_memberships'] ?? 0))
                        <button class="btn btn-light position-relative" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Notifications"
                                data-notification-trigger data-notification-count="{{ $notificationCount }}">
                            <i class="bi bi-bell"></i>
                            @if ($notificationCount > 0)
                                <span class="notification-dot" data-notification-dot>{{ $notificationCount > 9 ? '9+' : $notificationCount }}</span>
                            @endif
                        </button>
                        <div class="dropdown-menu dropdown-menu-end shadow-sm notification-menu">
                            <div class="px-3 py-2 border-bottom">
                                <div class="fw-semibold small">Notifications</div>
                            </div>
                            <a class="dropdown-item d-flex align-items-start gap-2 py-2"
                               href="{{ \Illuminate\Support\Facades\Route::has('payments.index') ? route('payments.index') : '#' }}">
                                <i class="bi bi-credit-card text-warning mt-1"></i>
                                <span>
                                    <span class="d-block small fw-semibold">{{ $layoutNotifications['pending_payments'] ?? 0 }} pending payments</span>
                                    <span class="d-block text-muted small">Review outstanding member balances.</span>
                                </span>
                            </a>
                            <a class="dropdown-item d-flex align-items-start gap-2 py-2"
                               href="{{ \Illuminate\Support\Facades\Route::has('members.index') ? route('members.index') : '#' }}">
                                <i class="bi bi-hourglass-split text-danger mt-1"></i>
                                <span>
                                    <span class="d-block small fw-semibold">{{ $layoutNotifications['expiring_memberships'] ?? 0 }} memberships expiring</span>
                                    <span class="d-block text-muted small">Expiring within the next 7 days.</span>
                                </span>
                            </a>
                        </div>
                    </div>

                    <div class="dropdown">
                        <button class="btn btn-light d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="avatar-circle" style="width: 30px; height: 30px; font-size: 0.8rem;">
                                @if (auth()->user()->avatar)
                                    <img src="{{ asset('storage/'.auth()->user()->avatar) }}" alt="{{ auth()->user()->name }}">
                                @else
                                    {{ str(auth()->user()->name)->substr(0, 1)->upper() }}
                                @endif
                            </span>
                            <span class="d-none d-md-inline small fw-semibold">{{ auth()->user()->name }}</span>
                            <i class="bi bi-chevron-down small"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                            <li class="px-3 py-2 border-bottom">
                                <div class="small fw-semibold">{{ auth()->user()->name }}</div>
                                <div class="small text-muted">{{ auth()->user()->role?->name ?? 'No role' }}</div>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                    <i class="bi bi-person me-2"></i>My Profile
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="bi bi-box-arrow-right me-2"></i>Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </header>

            <main class="app-content">
                <nav aria-label="breadcrumb" class="mb-3">
                    <ol class="breadcrumb mb-0 small">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        @hasSection('breadcrumb')
                            @yield('breadcrumb')
                        @else
                            <li class="breadcrumb-item active" aria-current="page">@yield('title', 'Dashboard')</li>
                        @endif
                    </ol>
                </nav>

                @if (session('status'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle me-1"></i>{{ session('status') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <div class="fw-semibold mb-1">Please correct the following:</div>
                        <ul class="mb-0 ps-3 small">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @yield('content')
            </main>

            <footer class="app-footer">
                <div class="d-flex flex-wrap justify-content-between gap-2">
                    <span>&copy; {{ date('Y') }} {{ config('app.name') }}</span>
                    <span>Built with Laravel {{ app()->version() }}</span>
                </div>
            </footer>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
