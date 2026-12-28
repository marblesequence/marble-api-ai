@php
    $user = auth()->user();
@endphp

<header class="app-header">
    <div class="app-header-accent" aria-hidden="true"></div>

    <div class="flex items-center gap-2.5 sm:gap-3 px-3 sm:px-4 lg:px-6 h-16">
        <button type="button" id="mobileSidebarBtn" class="header-icon-btn lg:hidden shrink-0" aria-label="Open sidebar">
            <x-icon name="menu" class="size-4.5"/>
        </button>

        <!-- Global Search (visible on mobile & desktop with live results) -->
        <form action="{{ route('dashboard.search') }}"
              method="GET"
              class="relative flex items-center flex-1 max-w-md min-w-0"
              data-global-search-form
              data-search-url="{{ route('dashboard.search') }}">
            <label for="globalSearchInput" class="sr-only">Search dashboard resources</label>
            <div class="relative w-full">
                <button type="submit"
                        class="absolute start-2.5 top-1/2 -translate-y-1/2 text-[var(--text-tertiary)] hover:text-[var(--text-primary)] p-1"
                        aria-label="Submit search">
                    <x-icon name="search" class="size-4"/>
                </button>
                <input id="globalSearchInput"
                       name="q"
                       type="search"
                       value="{{ request('q') }}"
                       autocomplete="off"
                       placeholder="Search models, endpoints, keys, configs..."
                       class="dc-input !rounded-full !py-1.5 !ps-9 !pe-14 !bg-[var(--surface-sunken)] !border-[var(--border-subtle)] text-[0.82rem]">
                <kbd class="hidden sm:inline-block pointer-events-none absolute end-2.5 top-1/2 -translate-y-1/2 rounded border border-[var(--border-default)] bg-[var(--surface-base)] px-1.5 py-0.5 font-mono text-[0.62rem] font-semibold text-[var(--text-tertiary)]">Ctrl K</kbd>
            </div>
            <div id="globalSearchResults"
                 hidden
                 class="absolute start-0 end-0 top-full mt-2 max-h-96 overflow-y-auto scroll-thin rounded-xl border border-[var(--border-default)] bg-[var(--surface-base)] shadow-xl z-50"></div>
        </form>

        <div class="ml-auto flex items-center gap-1.5 sm:gap-2 shrink-0">
            <!-- Quick Create Menu (RBAC aware) -->
            @if ($user->canManageModels() || $user->canManageKeys() || $user->canLogRequests())
                <div class="relative hidden sm:block" data-dropdown-wrap>
                    <button type="button" class="dc-btn-primary !py-2 !px-3 !text-[0.8rem]" data-dropdown-trigger aria-controls="quickCreateMenu" aria-expanded="false">
                        <span>New Record</span>
                        <x-icon name="chevron-down" class="size-3.5"/>
                    </button>
                    <div id="quickCreateMenu" data-dropdown-panel hidden class="absolute end-0 mt-2 w-52 rounded-xl border border-[var(--border-default)] bg-[var(--surface-base)] p-1.5 shadow-xl z-40">
                        @if ($user->canManageModels())
                            <a href="{{ route('dashboard.models.index') }}?create=1" class="block rounded-lg px-3 py-2 text-[0.82rem] font-medium text-[var(--text-primary)] hover:bg-[var(--surface-sunken)]">Register Model</a>
                            <a href="{{ route('dashboard.endpoints.index') }}?create=1" class="block rounded-lg px-3 py-2 text-[0.82rem] font-medium text-[var(--text-primary)] hover:bg-[var(--surface-sunken)]">Add API Endpoint</a>
                            <a href="{{ route('dashboard.configs.index') }}?create=1" class="block rounded-lg px-3 py-2 text-[0.82rem] font-medium text-[var(--text-primary)] hover:bg-[var(--surface-sunken)]">New Configuration</a>
                        @endif
                        @if ($user->canManageKeys())
                            <a href="{{ route('dashboard.keys.index') }}?create=1" class="block rounded-lg px-3 py-2 text-[0.82rem] font-medium text-[var(--text-primary)] hover:bg-[var(--surface-sunken)]">Issue API Key</a>
                        @endif
                        @if ($user->canLogRequests())
                            <a href="{{ route('dashboard.requests.index') }}?create=1" class="block rounded-lg px-3 py-2 text-[0.82rem] font-medium text-[var(--text-primary)] hover:bg-[var(--surface-sunken)]">Log Inference Request</a>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Theme toggle -->
            <button type="button" class="header-icon-btn" data-admin-theme-toggle aria-label="Toggle light or dark mode" title="Toggle theme">
                <span class="dark:hidden"><x-icon name="moon" class="size-4"/></span>
                <span class="hidden dark:inline"><x-icon name="sun" class="size-4"/></span>
            </button>

            <!-- User Menu -->
            <div class="relative" data-dropdown-wrap>
                <button type="button" class="flex items-center gap-2 rounded-full border border-[var(--border-subtle)] bg-[var(--surface-sunken)] ps-1 pe-2 sm:pe-3 py-1 hover:border-[var(--border-default)] transition-colors" data-dropdown-trigger aria-controls="userProfileMenu" aria-expanded="false">
                    @if ($user->avatar_url)
                        <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="size-7 rounded-full object-cover">
                    @else
                        <span class="grid place-items-center size-7 rounded-full bg-primary-600 text-white text-[0.7rem] font-bold">{{ $user->initials() }}</span>
                    @endif
                    <span class="hidden md:block text-left leading-tight">
                        <span class="block text-[0.78rem] font-semibold text-[var(--text-primary)]">{{ $user->name }}</span>
                    </span>
                    <x-icon name="chevron-down" class="size-3.5 text-[var(--text-tertiary)] hidden sm:block"/>
                </button>
                <div id="userProfileMenu" data-dropdown-panel hidden class="absolute end-0 mt-2 w-60 rounded-xl border border-[var(--border-default)] bg-[var(--surface-base)] p-2 shadow-xl z-40">
                    <div class="px-3 py-2 border-b border-[var(--border-subtle)] mb-1">
                        <p class="text-[0.84rem] font-semibold text-[var(--text-primary)]">{{ $user->name }}</p>
                        <p class="text-[0.75rem] text-[var(--text-tertiary)] truncate">{{ $user->email }}</p>
                        <span class="dc-badge dc-badge-success mt-1.5">{{ $user->roleLabel() }}</span>
                    </div>
                    <a href="{{ route('dashboard.activity.index') }}" class="block rounded-lg px-3 py-2 text-[0.82rem] text-[var(--text-secondary)] hover:bg-[var(--surface-sunken)] hover:text-[var(--text-primary)]">Activity History</a>
                    <a href="{{ route('home') }}" class="block rounded-lg px-3 py-2 text-[0.82rem] text-[var(--text-secondary)] hover:bg-[var(--surface-sunken)] hover:text-[var(--text-primary)]">Public Website</a>
                    <form method="POST" action="{{ route('logout') }}" class="mt-1 pt-1 border-t border-[var(--border-subtle)]">
                        @csrf
                        <button type="submit" class="w-full text-left rounded-lg px-3 py-2 text-[0.82rem] font-semibold text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-950/40">Sign out</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>
