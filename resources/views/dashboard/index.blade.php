@extends('layouts.dashboard')

@section('title', 'Overview')

@section('content')
    <!-- Hero Welcome Banner (Dreams Core forest-emerald banner, zero pulsing dots or AI fluff) -->
    <section class="hero-banner p-5 lg:p-7">
        <div class="flex flex-wrap items-start justify-between gap-6">
            <div>
                <h1 class="text-2xl lg:text-[1.75rem] font-extrabold tracking-tight text-white">
                    Welcome back, {{ auth()->user()->name }}
                </h1>
                <p class="mt-1.5 text-[0.88rem] text-white/75 max-w-xl">
                    Signed in as <strong class="text-white">{{ auth()->user()->roleLabel() }}</strong>. Live summary of registered AI models, API endpoints, credential records, and logged inference traffic from SQL.
                </p>

                <div class="mt-5 flex flex-wrap items-center gap-x-7 gap-y-3">
                    <div>
                        <p class="text-[0.68rem] uppercase tracking-wider font-semibold text-white/60">Logged Requests</p>
                        <p class="text-lg font-bold tabular-nums">{{ number_format($kpis['total_requests']) }}</p>
                    </div>
                    <div class="hidden sm:block w-px h-8 bg-white/20"></div>
                    <div>
                        <p class="text-[0.68rem] uppercase tracking-wider font-semibold text-white/60">2xx Success Rate</p>
                        <p class="text-lg font-bold tabular-nums">{{ $kpis['success_rate'] }}%</p>
                    </div>
                    <div class="hidden sm:block w-px h-8 bg-white/20"></div>
                    <div>
                        <p class="text-[0.68rem] uppercase tracking-wider font-semibold text-white/60">Avg Latency</p>
                        <p class="text-lg font-bold tabular-nums">{{ $kpis['avg_latency'] }} ms</p>
                    </div>
                    <div class="hidden sm:block w-px h-8 bg-white/20"></div>
                    <div>
                        <p class="text-[0.68rem] uppercase tracking-wider font-semibold text-white/60">Total Tokens</p>
                        <p class="text-lg font-bold tabular-nums">{{ number_format($kpis['total_tokens']) }}</p>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap gap-2.5">
                <a href="{{ route('dashboard.requests.index') }}" class="inline-flex items-center gap-2 rounded-lg bg-white text-primary-900 px-4 py-2 text-[0.82rem] font-semibold hover:bg-primary-50 transition-colors">
                    View Request Logs
                </a>
                <a href="{{ route('dashboard.requests.export') }}" class="inline-flex items-center gap-2 rounded-lg border border-white/25 bg-white/10 text-white px-4 py-2 text-[0.82rem] font-semibold hover:bg-white/20 transition-colors">
                    Export CSV
                </a>
            </div>
        </div>
    </section>

    <!-- 4 KPI Cards -->
    <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <article class="surface-card p-5">
            <div class="flex items-start justify-between">
                <span class="grid place-items-center size-11 rounded-xl bg-[#14201c] p-1.5"><img src="{{ asset('images/modules/model-registry.png') }}" alt="Model Registry" class="size-full object-contain"></span>
                <span class="dc-badge dc-badge-success">{{ $kpis['active_models'] }} active</span>
            </div>
            <p class="mt-3.5 text-[0.78rem] font-medium text-[var(--text-tertiary)]">Registered Models</p>
            <p class="mt-0.5 text-2xl font-extrabold text-[var(--text-primary)] tabular-nums">{{ $kpis['total_models'] }}</p>
            <a href="{{ route('dashboard.models.index') }}" class="mt-3 inline-block text-[0.78rem] font-semibold text-primary-600 dark:text-primary-400 hover:underline">Manage registry</a>
        </article>

        <article class="surface-card p-5">
            <div class="flex items-start justify-between">
                <span class="grid place-items-center size-11 rounded-xl bg-[#14201c] p-1.5"><img src="{{ asset('images/modules/api-endpoint-management.png') }}" alt="API Endpoints" class="size-full object-contain"></span>
                <span class="dc-badge dc-badge-success">{{ $kpis['active_endpoints'] }} active</span>
            </div>
            <p class="mt-3.5 text-[0.78rem] font-medium text-[var(--text-tertiary)]">API Endpoints</p>
            <p class="mt-0.5 text-2xl font-extrabold text-[var(--text-primary)] tabular-nums">{{ $kpis['total_endpoints'] }}</p>
            <a href="{{ route('dashboard.endpoints.index') }}" class="mt-3 inline-block text-[0.78rem] font-semibold text-primary-600 dark:text-primary-400 hover:underline">Manage endpoints</a>
        </article>

        <article class="surface-card p-5">
            <div class="flex items-start justify-between">
                <span class="grid place-items-center size-11 rounded-xl bg-[#14201c] p-1.5"><img src="{{ asset('images/modules/api-key-management.png') }}" alt="API Keys" class="size-full object-contain"></span>
                <span class="dc-badge dc-badge-info">{{ $kpis['active_keys'] }} active</span>
            </div>
            <p class="mt-3.5 text-[0.78rem] font-medium text-[var(--text-tertiary)]">API Keys</p>
            <p class="mt-0.5 text-2xl font-extrabold text-[var(--text-primary)] tabular-nums">{{ $kpis['total_keys'] }}</p>
            <a href="{{ route('dashboard.keys.index') }}" class="mt-3 inline-block text-[0.78rem] font-semibold text-primary-600 dark:text-primary-400 hover:underline">Manage credentials</a>
        </article>

        <article class="surface-card p-5">
            <div class="flex items-start justify-between">
                <span class="grid place-items-center size-11 rounded-xl bg-[#14201c] p-1.5"><img src="{{ asset('images/modules/configuration-management.png') }}" alt="Configurations" class="size-full object-contain"></span>
                <span class="dc-badge dc-badge-neutral">Versioned</span>
            </div>
            <p class="mt-3.5 text-[0.78rem] font-medium text-[var(--text-tertiary)]">Configurations</p>
            <p class="mt-0.5 text-2xl font-extrabold text-[var(--text-primary)] tabular-nums">{{ $kpis['total_configs'] }}</p>
            <a href="{{ route('dashboard.configs.index') }}" class="mt-3 inline-block text-[0.78rem] font-semibold text-primary-600 dark:text-primary-400 hover:underline">Manage parameters</a>
        </article>
    </section>

    <!-- Chart + Model Distribution -->
    <section class="grid grid-cols-1 xl:grid-cols-12 gap-5">
        <div class="surface-card xl:col-span-8 p-5">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                <div>
                    <h2 class="text-[1rem] font-bold text-[var(--text-primary)]">Inference Request Volume (14 Days)</h2>
                    <p class="text-[0.8rem] text-[var(--text-tertiary)]">Daily count of recorded requests grouped by outcome</p>
                </div>
                <div class="flex items-center gap-3 text-[0.75rem] text-[var(--text-secondary)]">
                    <span class="inline-flex items-center gap-1.5"><span class="size-2.5 rounded-sm bg-primary-600"></span>2xx OK</span>
                    <span class="inline-flex items-center gap-1.5"><span class="size-2.5 rounded-sm bg-amber-500"></span>4xx / 5xx</span>
                </div>
            </div>

            <div class="w-full overflow-x-auto">
                <svg viewBox="0 0 700 185" class="w-full min-w-[520px] h-48" role="img" aria-label="14-day inference request volume chart">
                    @foreach ($dailyChart as $idx => $day)
                        @php
                            $barW = 30;
                            $x = 18 + $idx * 48;
                            $okH = (int) round(($day['ok'] / $maxDaily) * 125);
                            $errH = (int) round(($day['err'] / $maxDaily) * 125);
                            $baseY = 148;
                        @endphp
                        <rect x="{{ $x }}" y="23" width="{{ $barW }}" height="125" rx="6" fill="var(--surface-sunken)"/>
                        @if ($okH > 0)
                            <rect x="{{ $x }}" y="{{ $baseY - $okH }}" width="{{ $barW }}" height="{{ $okH }}" rx="5" fill="#187f65"/>
                        @endif
                        @if ($errH > 0)
                            <rect x="{{ $x }}" y="{{ $baseY - $okH - $errH - ($okH > 0 ? 2 : 0) }}" width="{{ $barW }}" height="{{ $errH }}" rx="4" fill="#c4901d"/>
                        @endif
                        <text x="{{ $x + 15 }}" y="168" text-anchor="middle" font-size="10" fill="var(--text-tertiary)">{{ $idx % 2 === 0 ? $day['date'] : '' }}</text>
                        @if ($day['count'] > 0)
                            <text x="{{ $x + 15 }}" y="{{ max(16, $baseY - $okH - $errH - 7) }}" text-anchor="middle" font-size="9.5" font-weight="600" fill="var(--text-secondary)">{{ $day['count'] }}</text>
                        @endif
                    @endforeach
                </svg>
            </div>
        </div>

        <div class="surface-card xl:col-span-4 p-5 flex flex-col justify-between">
            <div>
                <h2 class="text-[1rem] font-bold text-[var(--text-primary)]">Model Usage Distribution</h2>
                <p class="text-[0.8rem] text-[var(--text-tertiary)] mb-4">Top models by logged request records</p>

                @php $maxModelReqs = max(1, (int) ($modelUsage->max('inference_requests_count') ?? 1)); @endphp
                <div class="space-y-3.5">
                    @foreach ($modelUsage as $m)
                        @php $pct = (int) round(($m->inference_requests_count / $maxModelReqs) * 100); @endphp
                        <div>
                            <div class="flex items-center justify-between text-[0.8rem] mb-1">
                                <span class="font-medium text-[var(--text-primary)] truncate">{{ $m->slug }}</span>
                                <span class="font-mono text-[var(--text-tertiary)]">{{ $m->inference_requests_count }}</span>
                            </div>
                            <div class="h-2 rounded-full bg-[var(--surface-sunken)] overflow-hidden">
                                <div class="h-full rounded-full bg-primary-600" style="width: {{ $pct }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="mt-5 pt-4 border-t border-[var(--border-subtle)] flex items-center gap-4">
                @php
                    $sr = max(0, min(100, (float) $kpis['success_rate']));
                    $circ = 2 * M_PI * 26;
                    $dashOk = ($sr / 100) * $circ;
                @endphp
                <svg viewBox="0 0 68 68" class="size-16 shrink-0" role="img" aria-label="HTTP 2xx success ring {{ $sr }} percent">
                    <circle cx="34" cy="34" r="26" fill="none" stroke="var(--surface-sunken)" stroke-width="8"/>
                    <circle cx="34" cy="34" r="26" fill="none" stroke="#187f65" stroke-width="8"
                            stroke-dasharray="{{ round($dashOk, 1) }} {{ round($circ, 1) }}"
                            stroke-linecap="round" transform="rotate(-90 34 34)"/>
                    <text x="34" y="37.5" text-anchor="middle" font-size="11" font-weight="700" fill="var(--text-primary)">{{ round($sr) }}%</text>
                </svg>
                <div class="grid grid-cols-3 gap-2 flex-1 text-center">
                    <div class="rounded-lg bg-[var(--surface-sunken)] p-2">
                        <p class="text-[0.65rem] text-[var(--text-tertiary)]">Active EP</p>
                        <p class="font-bold text-[0.9rem] text-[var(--text-primary)]">{{ $endpointBreakdown['active'] ?? 0 }}</p>
                    </div>
                    <div class="rounded-lg bg-[var(--surface-sunken)] p-2">
                        <p class="text-[0.65rem] text-[var(--text-tertiary)]">Degraded</p>
                        <p class="font-bold text-[0.9rem] text-amber-600 dark:text-amber-400">{{ $endpointBreakdown['degraded'] ?? 0 }}</p>
                    </div>
                    <div class="rounded-lg bg-[var(--surface-sunken)] p-2">
                        <p class="text-[0.65rem] text-[var(--text-tertiary)]">Inactive</p>
                        <p class="font-bold text-[0.9rem] text-[var(--text-secondary)]">{{ $endpointBreakdown['inactive'] ?? 0 }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Recent Requests + Activity Feed -->
    <section class="grid grid-cols-1 xl:grid-cols-12 gap-5">
        <div class="surface-card xl:col-span-7 overflow-hidden">
            <div class="flex items-center justify-between px-5 py-4 border-b border-[var(--border-subtle)]">
                <h2 class="text-[1rem] font-bold text-[var(--text-primary)]">Recent Inference Requests</h2>
                <a href="{{ route('dashboard.requests.index') }}" class="text-[0.8rem] font-semibold text-primary-600 dark:text-primary-400 hover:underline">View all</a>
            </div>
            <div class="overflow-x-auto">
                <table class="dc-table">
                    <thead>
                        <tr>
                            <th>Request ID</th>
                            <th>Model</th>
                            <th>Latency</th>
                            <th>Tokens</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentRequests as $req)
                            <tr>
                                <td class="font-mono text-[0.78rem] text-[var(--text-primary)]">{{ $req->request_uid }}</td>
                                <td class="font-mono text-[0.77rem] text-[var(--text-secondary)]">{{ $req->model?->slug ?? '-' }}</td>
                                <td class="tabular-nums">{{ $req->latency_ms }} ms</td>
                                <td class="tabular-nums">{{ number_format($req->total_tokens) }}</td>
                                <td>
                                    @if ($req->status_code >= 200 && $req->status_code < 300)
                                        <span class="dc-badge dc-badge-success">{{ $req->status_code }}</span>
                                    @elseif ($req->status_code >= 500)
                                        <span class="dc-badge dc-badge-danger">{{ $req->status_code }}</span>
                                    @else
                                        <span class="dc-badge dc-badge-warning">{{ $req->status_code }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-[var(--text-tertiary)] py-8">No inference requests logged yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="surface-card xl:col-span-5 overflow-hidden">
            <div class="flex items-center justify-between px-5 py-4 border-b border-[var(--border-subtle)]">
                <h2 class="text-[1rem] font-bold text-[var(--text-primary)]">Recent Activity</h2>
                <a href="{{ route('dashboard.activity.index') }}" class="text-[0.8rem] font-semibold text-primary-600 dark:text-primary-400 hover:underline">Audit log</a>
            </div>
            <ul class="divide-y divide-[var(--border-subtle)]">
                @forelse ($recentActivity as $log)
                    <li class="px-5 py-3.5">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[0.82rem] font-semibold text-[var(--text-primary)] truncate">{{ $log->subject_label }}</span>
                            <span class="dc-badge dc-badge-neutral shrink-0">{{ $log->action }}</span>
                        </div>
                        <p class="mt-0.5 text-[0.78rem] text-[var(--text-secondary)]">{{ $log->description }}</p>
                        <p class="mt-1 text-[0.71rem] text-[var(--text-tertiary)]">
                            {{ $log->user?->name ?? 'System' }} | {{ $log->created_at?->diffForHumans() }}
                        </p>
                    </li>
                @empty
                    <li class="px-5 py-8 text-center text-[var(--text-tertiary)] text-[0.84rem]">No activity recorded yet.</li>
                @endforelse
            </ul>
        </div>
    </section>
@endsection
