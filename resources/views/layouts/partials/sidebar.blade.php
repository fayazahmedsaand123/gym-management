<aside class="app-sidebar">
    <a href="{{ route('dashboard') }}" class="brand">
        @if ($brandLogoUrl ?? null)
            <img src="{{ $brandLogoUrl }}" alt="{{ config('gym.name') }}" class="brand-logo-img">
        @else
            <span class="brand-mark"><i class="bi bi-lightning-charge-fill"></i></span>
        @endif
        <span class="brand-text">{{ config('gym.name') }}</span>
    </a>

    <ul class="sidebar-nav">
        @foreach (config('navigation') as $section)
            @php
                $visibleItems = collect($section['items'])->filter(function ($item) {
                    return empty($item['permission']) || auth()->user()?->hasPermission($item['permission']);
                });
            @endphp

            @if ($visibleItems->isNotEmpty())
                <li class="sidebar-section">{{ $section['section'] }}</li>
            @endif

            @foreach ($visibleItems as $item)
                @php
                    $children = $item['children'] ?? [];
                    $hasChildren = count($children) > 0;
                    $childActive = collect($children)->contains(function ($child) {
                        return request()->routeIs($child['active'] ?? $child['route']);
                    });
                    $isActive = $childActive || request()->routeIs($item['active'] ?? $item['route']);
                    $available = \Illuminate\Support\Facades\Route::has($item['route']);
                    $url = $available ? route($item['route']) : '#';
                    $collapseId = 'nav-'.str($item['label'])->slug();
                @endphp

                <li>
                    @if ($hasChildren)
                        <a class="sidebar-link {{ $isActive ? 'active' : '' }} {{ $available ? '' : 'sidebar-link-muted' }}"
                           href="#{{ $collapseId }}" data-bs-toggle="collapse" role="button"
                           aria-expanded="{{ $isActive ? 'true' : 'false' }}" aria-controls="{{ $collapseId }}">
                            <i class="bi {{ $item['icon'] }}"></i>
                            <span>{{ $item['label'] }}</span>
                            <i class="bi bi-chevron-down ms-auto sidebar-chevron"></i>
                        </a>
                        <div class="collapse {{ $isActive ? 'show' : '' }}" id="{{ $collapseId }}">
                            <ul class="sidebar-subnav">
                                @foreach ($children as $child)
                                    @php
                                        $childAvailable = \Illuminate\Support\Facades\Route::has($child['route']);
                                        $childActive = request()->routeIs($child['active'] ?? $child['route']);
                                    @endphp
                                    <li>
                                        <a href="{{ $childAvailable ? route($child['route']) : '#' }}"
                                           class="sidebar-sublink {{ $childActive ? 'active' : '' }} {{ $childAvailable ? '' : 'sidebar-link-muted' }}">
                                            {{ $child['label'] }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @else
                        <a href="{{ $url }}" class="sidebar-link {{ $isActive ? 'active' : '' }} {{ $available ? '' : 'sidebar-link-muted' }}">
                            <i class="bi {{ $item['icon'] }}"></i>
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endif
                </li>
            @endforeach
        @endforeach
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
            <div class="overflow-hidden flex-grow-1">
                <div class="small fw-semibold text-white text-truncate">{{ auth()->user()->name }}</div>
                <div class="small text-truncate" style="color: var(--gym-sidebar-muted);">
                    {{ auth()->user()->role?->name ?? 'No role' }}
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-sm btn-link p-0 text-decoration-none" style="color: var(--gym-sidebar-muted);" title="Logout">
                    <i class="bi bi-box-arrow-right"></i>
                </button>
            </form>
        </div>
    </div>
</aside>
