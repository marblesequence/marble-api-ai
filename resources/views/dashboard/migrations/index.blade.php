@extends('layouts.dashboard')

@section('title', 'Database Migrations')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-extrabold tracking-tight text-[var(--text-primary)]">Database Migrations &amp; Deployment</h1>
            <p class="text-[0.84rem] text-[var(--text-tertiary)]">Run pending Laravel migrations, seed data, clear caches, or trigger automatic deployment via route URL.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <form method="POST" action="{{ route('dashboard.migrations.run') }}">
                @csrf
                <button type="submit" class="dc-btn-primary">Run Pending Migrations</button>
            </form>
            <form method="POST" action="{{ route('dashboard.migrations.seed') }}">
                @csrf
                <button type="submit" class="dc-btn-secondary">Run Seeder</button>
            </form>
            <form method="POST" action="{{ route('dashboard.migrations.cache-clear') }}">
                @csrf
                <button type="submit" class="dc-btn-secondary">Clear Caches</button>
            </form>
            <form method="POST" action="{{ route('dashboard.migrations.rollback') }}" onsubmit="return confirm('Rollback the last migration batch step?');">
                @csrf
                <button type="submit" class="dc-btn-danger">Rollback 1 Step</button>
            </form>
        </div>
    </div>

    <!-- Summary Strip -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
        <div class="surface-card p-4">
            <p class="text-[0.74rem] text-[var(--text-tertiary)]">Total Migration Files</p>
            <p class="mt-1 text-2xl font-extrabold tabular-nums text-[var(--text-primary)]">{{ $summary['total'] }}</p>
        </div>
        <div class="surface-card p-4">
            <p class="text-[0.74rem] text-[var(--text-tertiary)]">Applied (Ran)</p>
            <p class="mt-1 text-2xl font-extrabold tabular-nums text-primary-600 dark:text-primary-400">{{ $summary['ran'] }}</p>
        </div>
        <div class="surface-card p-4">
            <p class="text-[0.74rem] text-[var(--text-tertiary)]">Pending</p>
            <p class="mt-1 text-2xl font-extrabold tabular-nums {{ $summary['pending'] > 0 ? 'text-amber-600 dark:text-amber-400' : 'text-[var(--text-primary)]' }}">{{ $summary['pending'] }}</p>
        </div>
        <div class="surface-card p-4">
            <p class="text-[0.74rem] text-[var(--text-tertiary)]">Latest Batch</p>
            <p class="mt-1 text-2xl font-extrabold tabular-nums text-[var(--text-primary)]">#{{ $summary['latest_batch'] }}</p>
        </div>
    </div>

    <!-- Auto-Deploy Route Card -->
    <div class="surface-card p-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-[0.96rem] font-bold text-[var(--text-primary)]">Automatic Migration Deploy URL</h2>
                <p class="text-[0.8rem] text-[var(--text-tertiary)]">Opening this URL automatically runs pending migrations (`php artisan migrate --force`) and displays the live status report. Keep the token secret.</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ $deployUrl }}" class="dc-btn-secondary !text-xs">Open Auto-Migrate Route</a>
                <button type="button" class="dc-btn-primary !text-xs" data-copy-text="{{ $deployUrl }}">Copy URL</button>
            </div>
        </div>
        <code class="mt-3 block rounded-lg border border-[var(--border-subtle)] bg-[var(--surface-sunken)] px-3.5 py-2.5 font-mono text-[0.78rem] text-[var(--text-primary)] break-all">{{ $deployUrl }}</code>
    </div>

    @if ($lastOutput)
        <div class="surface-card overflow-hidden">
            <div class="px-5 py-3 border-b border-[var(--border-subtle)] bg-[var(--surface-sunken)] flex items-center justify-between">
                <h2 class="text-[0.82rem] font-bold text-[var(--text-primary)]">Last Artisan Output</h2>
            </div>
            <pre class="p-4 font-mono text-[0.78rem] whitespace-pre-wrap overflow-x-auto bg-[#0c0f0d] text-[#d7f2e7]">{{ $lastOutput }}</pre>
        </div>
    @endif

    <!-- Migration Status Table -->
    <div class="surface-card overflow-hidden">
        <div class="px-5 py-4 border-b border-[var(--border-subtle)]">
            <h2 class="text-[1rem] font-bold text-[var(--text-primary)]">Migration Files</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="dc-table">
                <thead>
                    <tr>
                        <th>Migration File</th>
                        <th>Status</th>
                        <th>Batch</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($migrations as $m)
                        <tr>
                            <td class="font-mono text-[0.8rem] text-[var(--text-primary)]">{{ $m['name'] }}</td>
                            <td>
                                @if ($m['ran'])
                                    <span class="dc-badge dc-badge-success">Ran</span>
                                @else
                                    <span class="dc-badge dc-badge-warning">Pending</span>
                                @endif
                            </td>
                            <td class="font-mono text-[0.78rem]">{{ $m['batch'] ?? '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
