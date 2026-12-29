<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ asset('favicon.png') }}" type="image/png">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <title>Create Account | MarbleSequence Console</title>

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
        <!-- Left: Create Account Form -->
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
                    <a href="{{ route('login') }}" class="rounded-lg py-2 text-center text-[0.82rem] font-semibold text-[var(--text-tertiary)] hover:text-[var(--text-primary)]">Sign In</a>
                    <a href="{{ route('register') }}" class="rounded-lg bg-[var(--surface-base)] py-2 text-center text-[0.82rem] font-semibold text-[var(--text-primary)] shadow-sm">Create Account</a>
                </div>

                <h1 class="mt-6 text-2xl sm:text-[1.7rem] font-extrabold tracking-tight text-[var(--text-primary)]">
                    Create your account
                </h1>
                <p class="mt-1.5 text-[0.88rem] text-[var(--text-tertiary)]">
                    Register a Developer workspace to manage API keys, inspect request logs, and monitor endpoint performance.
                </p>

                <div id="firebaseError" class="hidden mt-4 rounded-lg border border-red-300 dark:border-red-800/60 bg-red-50 dark:bg-red-950/40 px-3.5 py-2.5 text-[0.82rem] text-red-700 dark:text-red-300" role="alert"></div>

                <div class="mt-5">
                    <button type="button"
                            id="firebaseGoogleBtn"
                            class="w-full flex items-center justify-center gap-2.5 rounded-xl border border-[var(--border-default)] bg-[var(--surface-base)] hover:bg-[var(--surface-sunken)] px-4 py-2.5 text-[0.86rem] font-semibold text-[var(--text-primary)] transition-colors">
                        <x-icon name="google" class="size-4.5 shrink-0"/>
                        <span>Sign up with Google</span>
                    </button>
                </div>

                <div class="my-5 flex items-center gap-3 text-[0.75rem] text-[var(--text-tertiary)]">
                    <span class="h-px flex-1 bg-[var(--border-subtle)]"></span>
                    <span>or register with email</span>
                    <span class="h-px flex-1 bg-[var(--border-subtle)]"></span>
                </div>

                <form id="registerForm" method="POST" action="{{ route('register.store') }}" class="space-y-3.5" novalidate>
                    @csrf
                    <div>
                        <label for="name" class="dc-label">Full name</label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" placeholder="Enter your full name" class="dc-input" autocomplete="name" required autofocus>
                        @error('name')<p class="mt-1 text-[0.78rem] text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="email" class="dc-label">Work email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="Enter your work email" class="dc-input" autocomplete="email" required>
                        @error('email')<p class="mt-1 text-[0.78rem] text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="department" class="dc-label">Team / Department (optional)</label>
                        <input id="department" name="department" type="text" value="{{ old('department') }}" placeholder="Enter your team name" class="dc-input">
                        @error('department')<p class="mt-1 text-[0.78rem] text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label for="password" class="dc-label">Password</label>
                            <div class="relative">
                                <input id="password" name="password" type="password" placeholder="Min 8 characters" class="dc-input !pe-14" autocomplete="new-password" required>
                                <button type="button" data-toggle-pw="password" class="absolute end-2.5 top-1/2 -translate-y-1/2 text-[0.72rem] font-semibold text-[var(--text-tertiary)] hover:text-[var(--text-primary)]">Show</button>
                            </div>
                            @error('password')<p class="mt-1 text-[0.78rem] text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="password_confirmation" class="dc-label">Confirm password</label>
                            <div class="relative">
                                <input id="password_confirmation" name="password_confirmation" type="password" placeholder="Repeat password" class="dc-input !pe-14" autocomplete="new-password" required>
                                <button type="button" data-toggle-pw="password_confirmation" class="absolute end-2.5 top-1/2 -translate-y-1/2 text-[0.72rem] font-semibold text-[var(--text-tertiary)] hover:text-[var(--text-primary)]">Show</button>
                            </div>
                            <p id="pwMatchMsg" class="hidden mt-1 text-[0.74rem] font-medium"></p>
                        </div>
                    </div>

                    <!-- Live Password Strength & Requirements Checklist -->
                    <div class="rounded-xl border border-[var(--border-subtle)] bg-[var(--surface-sunken)] p-3 space-y-2.5">
                        <div class="flex items-center justify-between text-[0.74rem]">
                            <span class="font-semibold text-[var(--text-secondary)]">Password strength</span>
                            <span id="pwStrengthLabel" class="font-mono font-semibold text-[var(--text-tertiary)]">Enter password</span>
                        </div>
                        <div class="grid grid-cols-4 gap-1.5" aria-hidden="true">
                            <span id="pwBar1" class="h-1.5 rounded-full bg-[var(--border-default)] transition-colors"></span>
                            <span id="pwBar2" class="h-1.5 rounded-full bg-[var(--border-default)] transition-colors"></span>
                            <span id="pwBar3" class="h-1.5 rounded-full bg-[var(--border-default)] transition-colors"></span>
                            <span id="pwBar4" class="h-1.5 rounded-full bg-[var(--border-default)] transition-colors"></span>
                        </div>
                        <ul class="grid grid-cols-1 sm:grid-cols-2 gap-1 text-[0.73rem] text-[var(--text-tertiary)]" id="pwChecklist">
                            <li data-rule="len" class="flex items-center gap-1.5"><span data-dot class="size-1.5 rounded-full bg-[var(--border-strong)]"></span><span>At least 8 characters</span></li>
                            <li data-rule="upper" class="flex items-center gap-1.5"><span data-dot class="size-1.5 rounded-full bg-[var(--border-strong)]"></span><span>One uppercase letter (A-Z)</span></li>
                            <li data-rule="lower" class="flex items-center gap-1.5"><span data-dot class="size-1.5 rounded-full bg-[var(--border-strong)]"></span><span>One lowercase letter (a-z)</span></li>
                            <li data-rule="num" class="flex items-center gap-1.5"><span data-dot class="size-1.5 rounded-full bg-[var(--border-strong)]"></span><span>One number (0-9)</span></li>
                            <li data-rule="sym" class="flex items-center gap-1.5 sm:col-span-2"><span data-dot class="size-1.5 rounded-full bg-[var(--border-strong)]"></span><span>One special character (!@#$%^&amp;*)</span></li>
                        </ul>
                        <p id="pwClientError" class="hidden text-[0.75rem] font-medium text-red-600 dark:text-red-400" role="alert"></p>
                    </div>

                    <x-turnstile theme="auto" />

                    <button type="submit" class="dc-btn-primary w-full !py-2.5">
                        Create workspace account
                    </button>
                </form>

                <p class="mt-4 text-center text-[0.82rem] text-[var(--text-tertiary)]">
                    Already have an account?
                    <a href="{{ route('login') }}" class="font-semibold text-primary-600 dark:text-primary-400 hover:underline">Sign in</a>
                </p>
            </div>

            <p class="mt-6 text-[0.76rem] text-[var(--text-tertiary)]">
                By creating an account, you agree to our <a href="{{ route('terms') }}" class="underline">Terms &amp; Conditions</a> and <a href="{{ route('privacy') }}" class="underline">Privacy Policy</a>.
            </p>
        </div>

        <!-- Right: Workspace Highlights -->
        <div class="bg-[#14201c] text-white p-6 sm:p-9 flex flex-col justify-between">
            <div>
                <h2 class="text-lg font-bold tracking-tight">Included with Developer access</h2>
                <p class="mt-1.5 text-[0.83rem] text-white/65">
                    New accounts receive the Developer RBAC tier immediately with full visibility into registered models and endpoints.
                </p>

                <ul class="mt-6 space-y-3.5 text-[0.84rem] text-white/85">
                    <li class="flex items-start gap-2.5 rounded-xl border border-white/10 bg-white/[0.04] p-3.5">
                        <x-icon name="check" class="mt-0.5 size-4 text-primary-300 shrink-0"/>
                        <span>Issue and revoke your own SHA-256 hashed API keys with masked prefixes.</span>
                    </li>
                    <li class="flex items-start gap-2.5 rounded-xl border border-white/10 bg-white/[0.04] p-3.5">
                        <x-icon name="check" class="mt-0.5 size-4 text-primary-300 shrink-0"/>
                        <span>Log, filter, and export inference request records with automatic token totals.</span>
                    </li>
                    <li class="flex items-start gap-2.5 rounded-xl border border-white/10 bg-white/[0.04] p-3.5">
                        <x-icon name="check" class="mt-0.5 size-4 text-primary-300 shrink-0"/>
                        <span>Instant global search across models, endpoints, API keys, configs, and logs.</span>
                    </li>
                    <li class="flex items-start gap-2.5 rounded-xl border border-white/10 bg-white/[0.04] p-3.5">
                        <x-icon name="check" class="mt-0.5 size-4 text-primary-300 shrink-0"/>
                        <span>Upgrade anytime to Growth Plan or Enterprise Plan via Stripe.</span>
                    </li>
                </ul>
            </div>

            <div class="mt-8 pt-5 border-t border-white/10 text-[0.76rem] text-white/55">
                Marble Sequence Technologies | San Francisco &amp; Kandy
            </div>
        </div>
    </div>

    <script>
        (function () {
            const form = document.getElementById('registerForm');
            const pw = document.getElementById('password');
            const pwc = document.getElementById('password_confirmation');
            const matchMsg = document.getElementById('pwMatchMsg');
            const strengthLabel = document.getElementById('pwStrengthLabel');
            const clientErr = document.getElementById('pwClientError');
            const bars = [1, 2, 3, 4].map((i) => document.getElementById('pwBar' + i));

            document.querySelectorAll('[data-toggle-pw]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const target = document.getElementById(btn.getAttribute('data-toggle-pw'));
                    if (!target) return;
                    const show = target.type === 'password';
                    target.type = show ? 'text' : 'password';
                    btn.textContent = show ? 'Hide' : 'Show';
                });
            });

            const checkRules = (val) => ({
                len: val.length >= 8,
                upper: /[A-Z]/.test(val),
                lower: /[a-z]/.test(val),
                num: /[0-9]/.test(val),
                sym: /[^A-Za-z0-9]/.test(val),
            });

            const updateUI = () => {
                const val = pw.value;
                const rules = checkRules(val);
                let passed = 0;

                Object.entries(rules).forEach(([key, ok]) => {
                    if (ok) passed++;
                    const li = document.querySelector(`#pwChecklist [data-rule="${key}"]`);
                    if (!li) return;
                    const dot = li.querySelector('[data-dot]');
                    li.classList.toggle('text-primary-700', ok);
                    li.classList.toggle('dark:text-primary-300', ok);
                    li.classList.toggle('font-medium', ok);
                    if (dot) {
                        dot.className = ok
                            ? 'size-1.5 rounded-full bg-primary-600 dark:bg-primary-400'
                            : 'size-1.5 rounded-full bg-[var(--border-strong)]';
                    }
                });

                const level = val.length === 0 ? 0 : passed <= 2 ? 1 : passed === 3 ? 2 : passed === 4 ? 3 : 4;
                const meta = [
                    { label: 'Enter password', color: 'bg-[var(--border-default)]', text: 'text-[var(--text-tertiary)]' },
                    { label: 'Weak', color: 'bg-red-500', text: 'text-red-600 dark:text-red-400' },
                    { label: 'Fair', color: 'bg-amber-500', text: 'text-amber-600 dark:text-amber-400' },
                    { label: 'Good', color: 'bg-primary-400', text: 'text-primary-600 dark:text-primary-400' },
                    { label: 'Strong', color: 'bg-primary-600', text: 'text-primary-700 dark:text-primary-300' },
                ][level];

                strengthLabel.textContent = meta.label;
                strengthLabel.className = 'font-mono font-semibold ' + meta.text;
                bars.forEach((b, i) => {
                    b.className = 'h-1.5 rounded-full transition-colors ' + (i < level ? meta.color : 'bg-[var(--border-default)]');
                });

                if (pwc.value.length > 0) {
                    const matched = pw.value === pwc.value;
                    matchMsg.classList.remove('hidden');
                    matchMsg.textContent = matched ? 'Passwords match.' : 'Passwords do not match.';
                    matchMsg.className = 'mt-1 text-[0.74rem] font-medium ' + (matched ? 'text-primary-600 dark:text-primary-400' : 'text-red-600 dark:text-red-400');
                } else {
                    matchMsg.classList.add('hidden');
                }
                clientErr.classList.add('hidden');
                return passed === 5;
            };

            pw.addEventListener('input', updateUI);
            pwc.addEventListener('input', updateUI);

            form.addEventListener('submit', (e) => {
                const allOk = updateUI();
                if (!allOk) {
                    e.preventDefault();
                    clientErr.textContent = 'Please meet all 5 password requirements above before creating your account.';
                    clientErr.classList.remove('hidden');
                    pw.focus();
                    return;
                }
                if (pw.value !== pwc.value) {
                    e.preventDefault();
                    clientErr.textContent = 'Password confirmation does not match.';
                    clientErr.classList.remove('hidden');
                    pwc.focus();
                }
            });
        })();
    </script>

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
                        errBox.textContent = err?.message || 'Google sign-up was cancelled or could not be completed.';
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
