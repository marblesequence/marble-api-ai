@extends('layouts.landing')

@section('title', 'Console Access Preview — MarbleSequence')
@section('description', 'MarbleSequence Console authentication preview showcasing the four RBAC roles supported by the backend dashboard.')

@section('content')
    <section class="relative overflow-hidden py-16 lg:py-24">
        <div class="pointer-events-none absolute inset-0 grid-bg mask-fade-radial" aria-hidden="true"></div>
        <div class="container-oz relative grid gap-8 lg:grid-cols-[0.95fr_1.05fr] items-start">
            <div class="card card-pad" data-reveal>
                <div class="flex items-center justify-between gap-2">
                    <span class="inline-flex items-center gap-2 text-[0.82rem] font-medium text-text">
                        <x-icon name="lock" class="h-4 w-4 text-accent-ink"/>
                        Console Sign In
                    </span>
                </div>
                <h1 class="mt-4 text-2xl font-semibold tracking-tight text-text">MarbleSequence Dashboard</h1>
                <p class="mt-1.5 text-[0.88rem] text-muted">
                    Dashboard access will open once backend authentication is enabled.
                </p>

                <form class="mt-6 grid gap-4" onsubmit="event.preventDefault(); document.getElementById('login-notice').hidden = false;">
                    <div>
                        <label for="login-email" class="label">Work email</label>
                        <input id="login-email" type="email" class="input" placeholder="engineer@marblesequence.com" required>
                    </div>
                    <div>
                        <label for="login-password" class="label">Password</label>
                        <input id="login-password" type="password" class="input" placeholder="••••••••••••" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-full mt-1">
                        Preview Console Sign In
                        <x-icon name="arrow-right" class="icon icon-shift"/>
                    </button>
                </form>

                <div id="login-notice" class="mt-4 rounded-xl border border-warn/40 bg-warn/10 px-4 py-3 text-[0.83rem] text-warn" hidden role="status">
                    Dashboard sign-in is not yet enabled on the public landing website. Contact our team for onboarding details.
                </div>

                <p class="mt-5 text-[0.82rem] text-muted">
                    Need early workspace access? <a href="{{ route('contact') }}" class="text-accent-ink hover:underline">Request onboarding →</a>
                </p>
            </div>

            <div class="card card-pad" data-reveal>
                <h2 class="text-xl font-semibold text-text">Supported RBAC roles</h2>
                <p class="mt-1.5 text-[0.87rem] text-muted">
                    Each authenticated account is scoped to one of the following roles:
                </p>
                <div class="mt-6 grid gap-3">
                    @foreach ($rbacRoles as $role)
                        <div class="rounded-xl border border-line bg-bg-raised p-4">
                            <div class="flex items-center justify-between">
                                <span class="font-medium text-text">{{ $role['role'] }}</span>
                                <span class="badge font-mono text-[0.65rem]">Keys: {{ $role['permissions']['keys'] }}</span>
                            </div>
                            <p class="mt-1 text-[0.83rem] text-muted">{{ $role['description'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endsection
