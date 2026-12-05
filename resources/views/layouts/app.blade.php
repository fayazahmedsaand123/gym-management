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
        <aside class="app-sidebar">
            <a href="{{ route('dashboard') }}" class="brand">
                <span class="brand-mark"><i class="bi bi-lightning-charge-fill"></i></span>
                <span>GYM<span style="color: var(--gym-accent);">CORE</span></span>
            </a>

            <ul class="sidebar-nav">
                <li class="sidebar-section">Main</li>
                <li>
                    <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="bi bi-grid-1x2"></i> Dashboard
                    </a>
                </li>
                <li>
                    <a href="{{ route('profile.edit') }}" class="sidebar-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                        <i class="bi bi-person-gear"></i> My Profile
                    </a>
                </li>

                @can('permission', 'users.view')
                    <li class="sidebar-section">Administration</li>
                    <li>
                        <a href="{{ route('users.index') }}" class="sidebar-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                            <i class="bi bi-people"></i> User Accounts
                        </a>
                    </li>
                @endcan
            </ul>

            <div class="sidebar-user">
                <div class="d-flex align-items-center gap-2 px-2 py-2">
                    <span class="avatar-circle">
                        @if (auth()->user()->avatar)
                            <img src="{{ asset('storage/'.auth()->user()->avatar) }}" alt="{{ auth()->user()->name }}">
                        @else
                            {{ str(auth()->user()->name)->substr(0, 1)->upper() }}
                        @endif
                    </span>
                    <div class="overflow-hidden">
                        <div class="small fw-semibold text-white text-truncate">{{ auth()->user()->name }}</div>
                        <div class="small text-truncate" style="color: var(--gym-sidebar-muted);">
                            {{ auth()->user()->role?->name ?? 'No role' }}
                        </div>
                    </div>
                </div>
            </div>
        </aside>

        <div class="sidebar-backdrop"></div>

        <div class="app-main">
            <header class="app-topbar">
                <button type="button" class="btn btn-light d-lg-none" data-sidebar-toggle aria-label="Toggle navigation">
                    <i class="bi bi-list"></i>
                </button>

                <div class="flex-grow-1 min-w-0">
                    <h1 class="page-title text-truncate">@yield('title', 'Dashboard')</h1>
                    @hasSection('subtitle')
                        <p class="page-subtitle">@yield('subtitle')</p>
                    @endif
                </div>

                <div class="d-flex align-items-center gap-2">
                    @yield('actions')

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
</body>
</html>
