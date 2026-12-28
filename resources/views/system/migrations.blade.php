<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="{{ asset('favicon.png') }}" type="image/png">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <title>Migration Deployment Report | MarbleSequence</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">
    @vite(['resources/css/dashboard.css', 'resources/js/dashboard.js'])
</head>
<body class="min-h-screen bg-[var(--surface-canvas)] p-4 sm:p-8">
    <div class="mx-auto max-w-4xl space-y-5">
        <div class="hero-banner p-6 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-white">Automatic Migration Deployment Complete</h1>
                <p class="mt-1 text-[0.86rem] text-white/75">
                    Executed <code class="font-mono bg-white/10 px-1.5 py-0.5 rounded">php artisan migrate --force</code> |
                    {{ $summary['ran'] }} / {{ $summary['total'] }} migrations applied (Latest batch #{{ $summary['latest_batch'] }}).
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ $deployUrl }}" class="rounded-lg bg-white text-primary-900 px-4 py-2 text-[0.82rem] font-semibold hover:bg-primary-50">Re-run Migrations</a>
                @if ($isAdmin)
                    <a href="{{ route('dashboard.migrations.index') }}" class="rounded-lg border border-white/25 bg-white/10 text-white px-4 py-2 text-[0.82rem] font-semibold hover:bg-white/20">Open Manager</a>
                @else
                    <a href="{{ route('login') }}" class="rounded-lg border border-white/25 bg-white/10 text-white px-4 py-2 text-[0.82rem] font-semibold hover:bg-white/20">Admin Login</a>
                @endif
            </div>
        </div>

        <div class="surface-card overflow-hidden">
            <div class="px-5 py-3 border-b border-[var(--border-subtle)] bg-[var(--surface-sunken)]">
                <h2 class="text-[0.84rem] font-bold text-[var(--text-primary)]">Artisan Output</h2>
            </div>
            <pre class="p-4 font-mono text-[0.8rem] whitespace-pre-wrap overflow-x-auto bg-[#0c0f0d] text-[#d7f2e7]">{{ $output ?: 'Nothing to migrate.' }}</pre>
        </div>

        <div class="surface-card overflow-hidden">
            <div class="px-5 py-4 border-b border-[var(--border-subtle)] flex items-center justify-between">
                <h2 class="text-[0.98rem] font-bold text-[var(--text-primary)]">Database Migration Status</h2>
                <span class="dc-badge {{ $summary['pending'] > 0 ? 'dc-badge-warning' : 'dc-badge-success' }}">
                    {{ $summary['pending'] > 0 ? $summary['pending'].' pending' : 'Up to date' }}
                </span>
            </div>
            <div class="overflow-x-auto">
                <table class="dc-table">
                    <thead>
                        <tr>
                            <th>Migration</th>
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
                                <td class="font-mono text-[0.78rem]">{{ $m['batch'] ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
