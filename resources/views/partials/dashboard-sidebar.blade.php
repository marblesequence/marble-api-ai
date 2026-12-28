@php
    $user = auth()->user();
@endphp

<aside id="appSidebar" class="app-sidebar scroll-thin" aria-label="Sidebar navigation">
    <!-- Brand + Collapse Toggle + Mobile Close -->
    <div class="sidebar-header flex items-center justify-between h-16 px-4 shrink-0 border-b border-[var(--sidebar-border)]">
        <a href="{{ route('home') }}" class="flex items-center min-w-0" title="Back to MarbleSequence main website" aria-label="Go to MarbleSequence main website">
            <img src="{{ asset('images/brand/logo-full.png') }}" alt="MarbleSequence" class="sidebar-logo-full h-8 w-auto object-contain">
            <img src="{{ asset('favicon.png') }}" alt="MarbleSequence" class="sidebar-logo-small size-8 rounded-md object-contain">
        </a>
        <button type="button" id="sidebarCollapseBtn" class="hidden lg:inline-flex items-center justify-center size-7 rounded-md text-white/60 hover:text-white hover:bg-white/10 transition-colors shrink-0" aria-label="Toggle sidebar width">
            <svg class="sidebar-collapse-icon size-4 transition-transform" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
        </button>
        <button type="button" id="mobileSidebarCloseBtn" class="inline-flex lg:hidden items-center justify-center size-8 rounded-md text-white/75 hover:text-white hover:bg-white/10 transition-colors shrink-0" aria-label="Close sidebar menu">
            <x-icon name="close" class="size-5"/>
        </button>
    </div>

    <nav class="flex-1 overflow-y-auto scroll-thin px-3 py-3 space-y-1">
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
    </nav>

    <!-- Bottom user block -->
    <div class="p-3 border-t border-[var(--sidebar-border)]">
        <div class="flex items-center gap-2.5 px-2 py-2 rounded-lg bg-white/5">
            @if ($user->avatar_url)
                <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="size-8 rounded-full object-cover shrink-0">
            @else
                <span class="grid place-items-center size-8 rounded-full bg-primary-600 text-white text-xs font-bold shrink-0">
                    {{ $user->initials() }}
                </span>
            @endif
            <div class="sidebar-user-meta min-w-0 flex-1">
                <p class="text-[0.8rem] font-semibold text-white truncate">{{ $user->name }}</p>
                <p class="text-[0.69rem] text-white/55 truncate">{{ $user->roleLabel() }}</p>
            </div>
        </div>
    </div>
</aside>
