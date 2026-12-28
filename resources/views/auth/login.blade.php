<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ asset('favicon.png') }}" type="image/png">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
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
                    <a href="{{ route('home') }}" class="inline-flex items-center rounded-lg bg-[#14201c] px-3 py-1.5" aria-label="MarbleSequence home">
                        <img src="{{ asset('images/brand/logo-full.png') }}" alt="MarbleSequence" class="h-8 w-auto object-contain" width="144" height="52">
                    </a>
                    <button type="button" class="header-icon-btn" data-admin-theme-toggle aria-label="Toggle theme">
                        <span class="dark:hidden"><x-icon name="moon" class="size-4"/></span>
                        <span class="hidden dark:inline"><x-icon name="sun" class="size-4"/></span>
                    </button>
                </div>

                <!-- Sign In / Create Account tabs -->
                <div class="mt-7 grid grid-cols-2 rounded-xl bg-[var(--surface-sunken)] p-1 border border-[var(--border-subtle)]">
                    <a href="{{ route('login') }}" class="rounded-lg bg-[var(--surface-base)] py-2 text-center text-[0.82rem] font-semibold text-[var(--text-primary)] shadow-sm">Sign In</a>
                    <a href="{{ route('register') }}" class="rounded-lg py-2 text-center text-[0.82rem] font-semibold text-[var(--text-tertiary)] hover:text-[var(--text-primary)]">Create Account</a>
                </div>

                <h1 class="mt-6 text-2xl sm:text-[1.7rem] font-extrabold tracking-tight text-[var(--text-primary)]">
                    Sign in to the console
                </h1>
                <p class="mt-1.5 text-[0.88rem] text-[var(--text-tertiary)]">
                    Manage AI models, API endpoints, API keys, configurations, and inference request history.
                </p>

                @if (session('status'))
                    <div class="mt-4 rounded-lg border border-primary-300 bg-primary-50 dark:bg-primary-950/60 dark:border-primary-700 px-3.5 py-2.5 text-[0.83rem] text-primary-800 dark:text-primary-200">
                        {{ session('status') }}
                    </div>
                @endif

                <div id="firebaseError" class="hidden mt-4 rounded-lg border border-red-300 dark:border-red-800/60 bg-red-50 dark:bg-red-950/40 px-3.5 py-2.5 text-[0.82rem] text-red-700 dark:text-red-300" role="alert"></div>

                <!-- Firebase Google Sign-In -->
                <div class="mt-5">
                    <button type="button"
                            id="firebaseGoogleBtn"
                            class="w-full flex items-center justify-center gap-2.5 rounded-xl border border-[var(--border-default)] bg-[var(--surface-base)] hover:bg-[var(--surface-sunken)] px-4 py-2.5 text-[0.86rem] font-semibold text-[var(--text-primary)] transition-colors">
                        <x-icon name="google" class="size-4.5 shrink-0"/>
                        <span>Continue with Google</span>
                    </button>
                </div>

                <div class="my-5 flex items-center gap-3 text-[0.75rem] text-[var(--text-tertiary)]">
                    <span class="h-px flex-1 bg-[var(--border-subtle)]"></span>
                    <span>or continue with email</span>
                    <span class="h-px flex-1 bg-[var(--border-subtle)]"></span>
                </div>

                <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label for="email" class="dc-label">Work email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="Enter your work email" class="dc-input" autocomplete="email" required autofocus>
                        @error('email')
                            <p class="mt-1 text-[0.78rem] text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="dc-label">Password</label>
                        <input id="password" name="password" type="password" placeholder="Enter your password" class="dc-input" autocomplete="current-password" required>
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

                <p class="mt-4 text-center text-[0.82rem] text-[var(--text-tertiary)]">
                    New to MarbleSequence?
                    <a href="{{ route('register') }}" class="font-semibold text-primary-600 dark:text-primary-400 hover:underline">Create an account</a>
                </p>
            </div>

            <p class="mt-8 text-[0.76rem] text-[var(--text-tertiary)]">
                Marble Sequence Technologies | San Francisco &amp; Kandy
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

    @php
        $firebaseConfig = [
            'apiKey' => config('services.firebase.api_key'),
            'authDomain' => config('services.firebase.auth_domain'),
            'projectId' => config('services.firebase.project_id'),
            'storageBucket' => config('services.firebase.storage_bucket'),
            'messagingSenderId' => config('services.firebase.messaging_sender_id'),
            'appId' => config('services.firebase.app_id'),
        ];
    @endphp
    <script type="module">
        import { initializeApp } from "https://www.gstatic.com/firebasejs/13.5.1/firebase-app.js";
        import { getAuth, GoogleAuthProvider, signInWithPopup } from "https://www.gstatic.com/firebasejs/13.5.1/firebase-auth.js";

        const btn = document.getElementById('firebaseGoogleBtn');
        const errBox = document.getElementById('firebaseError');

        if (btn) {
            const firebaseConfig = @json($firebaseConfig);

            const app = initializeApp(firebaseConfig);
            const auth = getAuth(app);
            const provider = new GoogleAuthProvider();
            provider.setCustomParameters({ prompt: 'select_account' });

            btn.addEventListener('click', async () => {
                if (errBox) errBox.classList.add('hidden');
                btn.disabled = true;
                try {
                    const result = await signInWithPopup(auth, provider);
                    const idToken = await result.user.getIdToken();
                    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

                    const res = await fetch(@json(route('auth.firebase')), {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrf,
                        },
                        body: JSON.stringify({ id_token: idToken }),
                    });

                    const data = await res.json();
                    if (!res.ok) {
                        throw new Error(data.message || 'Unable to verify Google account.');
                    }

                    window.location.href = data.redirect || @json(route('dashboard.index'));
                } catch (err) {
                    if (errBox) {
                        errBox.textContent = err?.message || 'Google sign-in was cancelled or could not be completed.';
                        errBox.classList.remove('hidden');
                    }
                } finally {
                    btn.disabled = false;
                }
            });
        }
    </script>
</body>
</html>
