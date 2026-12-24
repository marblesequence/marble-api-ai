<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <title>Sign In | MarbleSequence Console</title>

    <script>
        (function () {
            try {
                var mode = localStorage.getItem('ms-admin-theme') || 'light';
                document.documentElement.setAttribute('data-theme', mode === 'dark' ? 'dark' : 'light');
            } catch (e) {}
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">

    @vite(['resources/css/dashboard.css', 'resources/js/dashboard.js'])
    @if (config('services.turnstile.enabled'))
        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    @endif
</head>
<body class="min-h-screen flex flex-col justify-center bg-[var(--surface-canvas)] p-4 sm:p-6">
    <div class="mx-auto w-full max-w-5xl grid lg:grid-cols-[1.05fr_0.95fr] overflow-hidden rounded-2xl border border-[var(--border-subtle)] bg-[var(--surface-base)] shadow-[var(--shadow-lg)]">
        <!-- Left: Sign In Form -->
        <div class="p-6 sm:p-10 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between gap-3">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 text-[var(--text-primary)] font-bold text-lg tracking-tight">
                        <span class="grid place-items-center size-8 rounded-lg bg-primary-600 text-white">
                            <svg class="size-4.5" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                                <path d="M8 22V10l4.5 6.2L17 10v12" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/>
                                <circle cx="23.2" cy="11.2" r="2.4" fill="currentColor"/>
                                <path d="M21 21.5h4.4" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"/>
                            </svg>
                        </span>
                        <span>MarbleSequence</span>
                    </a>
                    <button type="button" class="header-icon-btn" data-admin-theme-toggle aria-label="Toggle theme">
                        <span class="dark:hidden"><x-icon name="moon" class="size-4"/></span>
                        <span class="hidden dark:inline"><x-icon name="sun" class="size-4"/></span>
                    </button>
                </div>

                <h1 class="mt-8 text-2xl sm:text-[1.7rem] font-extrabold tracking-tight text-[var(--text-primary)]">
                    Sign in to the console
                </h1>
                <p class="mt-1.5 text-[0.88rem] text-[var(--text-tertiary)]">
                    Manage AI models, API endpoints, API keys, configurations, and inference request history.
                </p>

                @if (session('status'))
                    <div class="mt-5 rounded-lg border border-primary-300 bg-primary-50 dark:bg-primary-950/60 dark:border-primary-700 px-3.5 py-2.5 text-[0.83rem] text-primary-800 dark:text-primary-200">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.attempt') }}" class="mt-6 space-y-4">
                    @csrf
                    <div>
                        <label for="email" class="dc-label">Work email</label>
                        <input id="email" name="email" type="email" value="{{ old('email', 'admin@marblesequence.com') }}" class="dc-input" autocomplete="email" required autofocus>
                        @error('email')
                            <p class="mt-1 text-[0.78rem] text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="dc-label">Password</label>
                        <input id="password" name="password" type="password" value="password" class="dc-input" autocomplete="current-password" required>
                        @error('password')
                            <p class="mt-1 text-[0.78rem] text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-between text-[0.82rem]">
                        <label class="inline-flex items-center gap-2 text-[var(--text-secondary)] cursor-pointer">
                            <input type="checkbox" name="remember" class="rounded border-[var(--border-default)] text-primary-600">
                            <span>Keep me signed in</span>
                        </label>
                        <a href="{{ route('home') }}" class="text-primary-600 dark:text-primary-400 font-semibold hover:underline">Back to website</a>
                    </div>

                    <x-turnstile theme="auto" />

                    <button type="submit" class="dc-btn-primary w-full !py-2.5">
                        Sign in to dashboard
                    </button>
                </form>
            </div>

            <p class="mt-8 text-[0.76rem] text-[var(--text-tertiary)]">
                Marble Sequence Technologies — San Francisco &amp; Kandy
            </p>
        </div>

        <!-- Right: Forest-Emerald RBAC Access Switcher -->
        <div class="bg-[#14201c] text-white p-6 sm:p-9 flex flex-col justify-between">
            <div>
                <h2 class="text-lg font-bold tracking-tight">Workspace access roles</h2>
                <p class="mt-1.5 text-[0.83rem] text-white/65">
                    Select any role below to populate sign-in credentials for each permission tier. Default password: <code class="rounded bg-white/10 px-1.5 py-0.5 font-mono text-[0.78rem] text-white">password</code>
                </p>

                <div class="mt-6 space-y-2.5">
                    @foreach ($demoAccounts as $acc)
                        <button type="button"
                                onclick="document.getElementById('email').value='{{ $acc['email'] }}'; document.getElementById('password').value='password';"
                                class="w-full text-left rounded-xl border border-white/10 bg-white/[0.04] px-4 py-3 hover:bg-white/[0.09] hover:border-primary-400/50 transition-colors">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[0.86rem] font-semibold text-white">{{ $acc['role'] }}</span>
                                <span class="font-mono text-[0.72rem] text-primary-300">{{ $acc['email'] }}</span>
                            </div>
                            <p class="mt-1 text-[0.76rem] text-white/60">{{ $acc['access'] }}</p>
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="mt-8 pt-5 border-t border-white/10 flex flex-wrap gap-2 text-[0.74rem] text-white/55">
                <span>Model Registry</span>
                <span>/</span>
                <span>API Endpoints</span>
                <span>/</span>
                <span>API Keys</span>
                <span>/</span>
                <span>Request Logs</span>
                <span>/</span>
                <span>Configurations</span>
            </div>
        </div>
    </div>
</body>
</html>
