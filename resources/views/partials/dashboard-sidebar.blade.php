@php
    $user = auth()->user();
    $favItems = [
        ['label' => 'Overview', 'route' => 'dashboard.index', 'match' => 'dashboard.index', 'icon' => 'bar-chart', 'tone' => 'bg-primary-600'],
        ['label' => 'Models', 'route' => 'dashboard.models.index', 'match' => 'dashboard.models.*', 'icon' => 'boxes', 'tone' => 'bg-emerald-700'],
        ['label' => 'Endpoints', 'route' => 'dashboard.endpoints.index', 'match' => 'dashboard.endpoints.*', 'icon' => 'route', 'tone' => 'bg-teal-700'],
        ['label' => 'API Keys', 'route' => 'dashboard.keys.index', 'match' => 'dashboard.keys.*', 'icon' => 'key', 'tone' => 'bg-amber-600'],
        ['label' => 'Requests', 'route' => 'dashboard.requests.index', 'match' => 'dashboard.requests.*', 'icon' => 'activity', 'tone' => 'bg-sky-700'],
        ['label' => 'Configs', 'route' => 'dashboard.configs.index', 'match' => 'dashboard.configs.*', 'icon' => 'sliders', 'tone' => 'bg-slate-600'],
    ];
@endphp

<aside id="appSidebar" class="app-sidebar scroll-thin" aria-label="Sidebar navigation">
    <!-- Brand + Collapse Toggle -->
    <div class="sidebar-header flex items-center justify-between h-16 px-4 shrink-0 border-b border-[var(--sidebar-border)]">
        <a href="{{ route('dashboard.index') }}" class="flex items-center gap-2.5 min-w-0">
            <span class="grid place-items-center size-8 rounded-lg bg-primary-500 text-white shrink-0">
                <svg class="size-4.5" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                    <path d="M8 22V10l4.5 6.2L17 10v12" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/>
                    <circle cx="23.2" cy="11.2" r="2.4" fill="currentColor"/>
                    <path d="M21 21.5h4.4" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"/>
                </svg>
            </span>
            <span class="sidebar-brand-text text-[0.98rem] font-bold tracking-tight text-white truncate">MarbleSequence</span>
        </a>
        <button type="button" id="sidebarCollapseBtn" class="hidden lg:inline-flex items-center justify-center size-7 rounded-md text-white/60 hover:text-white hover:bg-white/10 transition-colors" aria-label="Toggle sidebar width">
            <svg class="sidebar-collapse-icon size-4 transition-transform" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
        </button>
    </div>

    <nav class="flex-1 overflow-y-auto scroll-thin px-3 py-3 space-y-1">
        <!-- Favorites 2-column quick grid (Dreams Core pattern) -->
        <div class="sidebar-favorites mb-2">
            <button type="button" class="flex items-center justify-between w-full px-1.5 py-1.5 text-[0.66rem] font-bold uppercase tracking-wider text-white/45 hover:text-white/75" data-fav-toggle aria-controls="sidebarFavGrid" aria-expanded="true">
                <span>Quick Access</span>
                <span class="px-1.5 py-0.5 rounded-full text-[0.62rem] bg-white/10 text-white/70">6</span>
            </button>
            <div id="sidebarFavGrid" class="grid grid-cols-2 gap-1.5 pt-1 pb-2">
                @foreach ($favItems as $fav)
                    <a href="{{ route($fav['route']) }}" class="favorite-tile {{ request()->routeIs($fav['match']) ? 'is-active' : '' }}">
                        <span class="grid place-items-center size-8 rounded-lg {{ $fav['tone'] }} text-white">
                            <x-icon :name="$fav['icon']" class="size-4"/>
                        </span>
                        <span class="text-[0.69rem] font-medium truncate w-full text-center">{{ $fav['label'] }}</span>
                    </a>
                @endforeach
            </div>
        </div>

        <p class="sidebar-group-title">Operations</p>
        <a href="{{ route('dashboard.index') }}" class="sidebar-link {{ request()->routeIs('dashboard.index') ? 'is-active' : '' }}">
            <x-icon name="bar-chart" class="size-4 shrink-0"/>
            <span class="sidebar-label">Overview</span>
        </a>
        <a href="{{ route('dashboard.models.index') }}" class="sidebar-link {{ request()->routeIs('dashboard.models.*') ? 'is-active' : '' }}">
            <x-icon name="boxes" class="size-4 shrink-0"/>
            <span class="sidebar-label">Model Registry</span>
        </a>
        <a href="{{ route('dashboard.endpoints.index') }}" class="sidebar-link {{ request()->routeIs('dashboard.endpoints.*') ? 'is-active' : '' }}">
            <x-icon name="route" class="size-4 shrink-0"/>
            <span class="sidebar-label">API Endpoints</span>
        </a>
        <a href="{{ route('dashboard.keys.index') }}" class="sidebar-link {{ request()->routeIs('dashboard.keys.*') ? 'is-active' : '' }}">
            <x-icon name="key" class="size-4 shrink-0"/>
            <span class="sidebar-label">API Keys</span>
        </a>
        <a href="{{ route('dashboard.configs.index') }}" class="sidebar-link {{ request()->routeIs('dashboard.configs.*') ? 'is-active' : '' }}">
            <x-icon name="sliders" class="size-4 shrink-0"/>
            <span class="sidebar-label">Configurations</span>
        </a>

        <p class="sidebar-group-title">Monitoring</p>
        <a href="{{ route('dashboard.requests.index') }}" class="sidebar-link {{ request()->routeIs('dashboard.requests.*') ? 'is-active' : '' }}">
            <x-icon name="activity" class="size-4 shrink-0"/>
            <span class="sidebar-label">Inference Requests</span>
        </a>
        <a href="{{ route('dashboard.activity.index') }}" class="sidebar-link {{ request()->routeIs('dashboard.activity.*') ? 'is-active' : '' }}">
            <x-icon name="shield" class="size-4 shrink-0"/>
            <span class="sidebar-label">Activity &amp; Audit</span>
        </a>

        <p class="sidebar-group-title">Billing &amp; System</p>
        <a href="{{ route('dashboard.billing.index') }}" class="sidebar-link {{ request()->routeIs('dashboard.billing.*') ? 'is-active' : '' }}">
            <x-icon name="check" class="size-4 shrink-0"/>
            <span class="sidebar-label">Billing &amp; Plans</span>
        </a>
        @if ($user->isAdmin())
            <a href="{{ route('dashboard.migrations.index') }}" class="sidebar-link {{ request()->routeIs('dashboard.migrations.*') ? 'is-active' : '' }}">
                <x-icon name="database" class="size-4 shrink-0"/>
                <span class="sidebar-label">DB Migrations</span>
            </a>
        @endif

        <p class="sidebar-group-title">Public Site</p>
        <a href="{{ route('home') }}" class="sidebar-link">
            <x-icon name="layers" class="size-4 shrink-0"/>
            <span class="sidebar-label">Landing Website</span>
        </a>
        <a href="{{ route('nvidia') }}" class="sidebar-link">
            <x-icon name="cpu" class="size-4 shrink-0"/>
            <span class="sidebar-label">NVIDIA Architecture</span>
        </a>
    </nav>

    <!-- Bottom user block -->
    <div class="p-3 border-t border-[var(--sidebar-border)]">
        <div class="flex items-center gap-2.5 px-2 py-2 rounded-lg bg-white/5">
            <span class="grid place-items-center size-8 rounded-full bg-primary-600 text-white text-xs font-bold shrink-0">
                {{ $user->initials() }}
            </span>
            <div class="sidebar-user-meta min-w-0 flex-1">
                <p class="text-[0.8rem] font-semibold text-white truncate">{{ $user->name }}</p>
                <p class="text-[0.69rem] text-white/55 truncate">{{ $user->roleLabel() }}</p>
            </div>
        </div>
    </div>
</aside>
