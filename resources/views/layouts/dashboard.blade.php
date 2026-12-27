<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ asset('favicon.png') }}" type="image/png">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <title>@yield('title', 'Dashboard') | MarbleSequence Admin</title>

    <script>
        (function () {
            try {
                var mode = localStorage.getItem('ms-admin-theme') || 'light';
                document.documentElement.setAttribute('data-theme', mode === 'dark' ? 'dark' : 'light');
                document.documentElement.style.colorScheme = mode === 'dark' ? 'dark' : 'light';
            } catch (e) {}
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">

    @vite(['resources/css/dashboard.css', 'resources/js/dashboard.js'])
</head>
<body>
    <div id="appShell" class="app-shell">
        <div id="sidebarBackdrop" class="fixed inset-0 z-30 bg-black/45 lg:hidden" hidden></div>

        @include('partials.dashboard-sidebar')

        <div class="app-main">
            @include('partials.dashboard-header')

            <main class="flex-1 p-4 lg:p-6 space-y-5 max-w-[1600px] w-full mx-auto">
                @if (session('status'))
                    <div class="rounded-xl border border-primary-300/60 bg-primary-50 dark:bg-primary-950/60 dark:border-primary-700/60 px-4 py-3 text-[0.86rem] font-medium text-primary-800 dark:text-primary-200 flex items-center justify-between gap-3" role="status">
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                @if (session('new_api_key'))
                    <div class="rounded-xl border border-accent-400/60 bg-accent-50 dark:bg-accent-500/15 px-4 py-3.5 text-[0.85rem]" role="alert">
                        <p class="font-semibold text-[var(--text-primary)]">Copy your new API key now. It will not be shown again.</p>
                        <div class="mt-2 flex flex-wrap items-center gap-2">
                            <code class="rounded-lg bg-[var(--surface-base)] border border-[var(--border-default)] px-3 py-1.5 font-mono text-[0.8rem] text-[var(--text-primary)] break-all">{{ session('new_api_key') }}</code>
                            <button type="button" class="dc-btn-secondary !py-1.5 !text-xs" data-copy-text="{{ session('new_api_key') }}">Copy key</button>
                        </div>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="rounded-xl border border-red-300 dark:border-red-800/60 bg-red-50 dark:bg-red-950/40 px-4 py-3 text-[0.84rem] text-red-800 dark:text-red-200" role="alert">
                        <p class="font-semibold mb-1">Please fix the following validation errors:</p>
                        <ul class="list-disc ps-5 space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>

            <footer class="border-t border-[var(--border-subtle)] px-4 lg:px-6 py-4 text-[0.78rem] text-[var(--text-tertiary)] flex flex-wrap items-center justify-between gap-2">
                <span>MarbleSequence Operations Console — {{ config('marblesequence.brand.company') }}</span>
                <a href="{{ route('home') }}" class="hover:text-[var(--text-primary)]">View public website</a>
            </footer>
        </div>
    </div>
</body>
</html>
