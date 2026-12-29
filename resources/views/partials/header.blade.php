@php
    $navModules = config('marblesequence.modules');
    $isHome = request()->routeIs('home');
@endphp

<header class="site-header">
    <div class="container-oz flex h-16 items-center gap-4 lg:gap-6">
        <x-brand-logo />

        <nav class="relative hidden lg:block" aria-label="Primary navigation">
            <ul class="flex items-center gap-0.5">
                <li class="relative">
                    <button type="button"
                            class="nav-link {{ request()->routeIs('platform') ? 'is-active' : '' }}"
                            data-mega-trigger
                            data-nav-sections="models,preview,capabilities"
                            aria-controls="mega-platform"
                            aria-expanded="false">
                        Platform
                        <x-icon name="chevron-down" class="h-3.5 w-3.5 opacity-70"/>
                    </button>
                    <div id="mega-platform" class="mega" hidden>
                        <ul class="grid grid-cols-2 gap-1">
                            @foreach ($navModules as $mod)
                                <li>
                                    <a href="{{ route('platform') }}#module-{{ $mod['key'] }}" class="mega-item">
                                        <span class="grid h-9 w-9 flex-none place-items-center rounded-lg border border-line bg-[#0e1216] p-1">
                                            <img src="{{ asset($mod['image']) }}" alt="{{ $mod['name'] }}" class="h-full w-full object-contain" loading="lazy">
                                        </span>
                                        <span class="min-w-0">
                                            <span class="block text-[0.84rem] font-medium text-text leading-tight">{{ $mod['name'] }}</span>
                                            <span class="mt-0.5 block text-[0.76rem] leading-snug text-muted">{{ $mod['short'] }}</span>
                                        </span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                        <a href="{{ route('platform') }}" class="mt-2 flex items-center justify-between rounded-xl border border-line bg-surface-2 px-4 py-2.5 text-[0.82rem] text-muted transition-colors hover:text-text">
                            View complete control-plane architecture &amp; scope
                            <x-icon name="arrow-right" class="h-4 w-4"/>
                        </a>
                    </div>
                </li>
                <li>
                    <a href="{{ $isHome ? '#workflows' : route('workflows') }}"
                       data-nav-sections="workflows"
                       class="nav-link {{ request()->routeIs('workflows') ? 'is-active' : '' }}">Workflows</a>
                </li>
                <li>
                    <a href="{{ $isHome ? '#governance' : route('home').'#governance' }}"
                       data-nav-sections="governance"
                       class="nav-link">Governance</a>
                </li>
                <li>
                    <a href="{{ $isHome ? '#pricing' : route('pricing') }}"
                       data-nav-sections="pricing"
                       class="nav-link {{ request()->routeIs('pricing', 'pricing.*') ? 'is-active' : '' }}">Pricing</a>
                </li>
                <li>
                    <a href="{{ route('company') }}"
                       data-nav-sections="testimonials,faq,cta"
                       class="nav-link {{ request()->routeIs('company') ? 'is-active' : '' }}">Company</a>
                </li>
                <li>
                    <a href="{{ route('contact') }}"
                       class="nav-link {{ request()->routeIs('contact') ? 'is-active' : '' }}">Contact</a>
                </li>
            </ul>
        </nav>

        <div class="ml-auto flex items-center gap-1.5 sm:gap-2">
            <button type="button" class="btn btn-ghost btn-sm btn-icon" data-theme-toggle aria-label="Switch color theme" title="Toggle dark/light theme">
                <span class="dark:hidden"><x-icon name="moon" class="h-4 w-4"/></span>
                <span class="hidden dark:inline"><x-icon name="sun" class="h-4 w-4"/></span>
            </button>
            <a href="{{ route('product') }}" class="btn btn-primary btn-sm hidden sm:inline-flex whitespace-nowrap {{ request()->routeIs('product') ? 'ring-2 ring-accent/40' : '' }}">
                MarbleSequence Gateway
                <x-icon name="arrow-right" class="icon icon-shift"/>
            </a>
            <button type="button"
                    class="btn btn-ghost btn-sm btn-icon lg:hidden"
                    data-mobile-toggle
                    aria-controls="mobile-nav"
                    aria-expanded="false"
                    aria-label="Open navigation menu">
                <x-icon name="menu" class="h-5 w-5"/>
            </button>
        </div>
    </div>

    <div id="mobile-nav" class="border-t border-line bg-bg lg:hidden" hidden>
        <nav class="container-oz grid gap-1 py-4" aria-label="Mobile navigation">
            <a href="{{ route('platform') }}" class="rounded-lg px-3 py-2.5 text-[0.95rem] font-medium text-text hover:bg-surface-2">Platform Modules</a>
            <a href="{{ route('workflows') }}" class="rounded-lg px-3 py-2.5 text-[0.95rem] font-medium text-text hover:bg-surface-2">Developer Workflows</a>
            <a href="{{ route('pricing') }}" class="rounded-lg px-3 py-2.5 text-[0.95rem] font-medium text-text hover:bg-surface-2">Pricing</a>
            <a href="{{ route('company') }}" class="rounded-lg px-3 py-2.5 text-[0.95rem] font-medium text-text hover:bg-surface-2">Company &amp; Offices</a>
            <a href="{{ route('contact') }}" class="rounded-lg px-3 py-2.5 text-[0.95rem] font-medium text-text hover:bg-surface-2">Contact</a>
            <div class="mt-3 border-t border-line pt-4">
                <a href="{{ route('product') }}" class="btn btn-primary btn-sm w-full">
                    MarbleSequence Gateway
                    <x-icon name="arrow-right" class="icon icon-shift"/>
                </a>
            </div>
        </nav>
    </div>
</header>
