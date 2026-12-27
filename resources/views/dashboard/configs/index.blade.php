@extends('layouts.dashboard')

@section('title', 'Configurations')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-3.5">
            <span class="grid place-items-center size-11 rounded-xl bg-[#14201c] p-1.5 shrink-0"><img src="{{ asset('images/modules/configuration-management.png') }}" alt="Configurations" class="size-full object-contain"></span>
            <div>
                <h1 class="text-xl font-extrabold tracking-tight text-[var(--text-primary)]">Configuration Management</h1>
                <p class="text-[0.84rem] text-[var(--text-tertiary)]">Validated model parameters, timeout/retry policies, and revision-tracked JSON options.</p>
            </div>
        </div>
        @if (auth()->user()->canManageConfigs())
            <button type="button" class="dc-btn-primary" data-modal-open="createConfigModal">New Configuration</button>
        @endif
    </div>

    <form method="GET" action="{{ route('dashboard.configs.index') }}" class="surface-card p-4 grid grid-cols-1 sm:grid-cols-3 gap-3">
        <input type="search" name="search" value="{{ $search }}" placeholder="Search configuration name..." class="dc-input">
        <select name="model_id" class="dc-select">
            <option value="">All models</option>
            @foreach ($models as $m)
                <option value="{{ $m->id }}" @selected((string) $modelId === (string) $m->id)>{{ $m->slug }}</option>
            @endforeach
        </select>
        <button type="submit" class="dc-btn-secondary">Filter</button>
    </form>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        @forelse ($configs as $cfg)
            <article class="surface-card p-5 flex flex-col justify-between gap-4">
                <div>
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h2 class="text-[1rem] font-bold text-[var(--text-primary)]">{{ $cfg->name }}</h2>
                            <p class="mt-0.5 font-mono text-[0.75rem] text-primary-600 dark:text-primary-400">
                                {{ $cfg->model?->slug ?? '—' }}
                                @if ($cfg->endpoint)
                                    <span class="text-[var(--text-tertiary)]">→ {{ $cfg->endpoint->name }}</span>
                                @endif
                            </p>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span class="dc-badge dc-badge-info font-mono">v{{ $cfg->revision }}</span>
                            <span class="dc-badge {{ $cfg->is_active ? 'dc-badge-success' : 'dc-badge-neutral' }}">{{ $cfg->is_active ? 'Active' : 'Disabled' }}</span>
                        </div>
                    </div>

                    <dl class="mt-4 grid grid-cols-2 sm:grid-cols-5 gap-2 text-center">
                        <div class="rounded-lg bg-[var(--surface-sunken)] p-2">
                            <dt class="text-[0.66rem] text-[var(--text-tertiary)]">Temp</dt>
                            <dd class="font-mono text-[0.8rem] font-semibold">{{ $cfg->temperature }}</dd>
                        </div>
                        <div class="rounded-lg bg-[var(--surface-sunken)] p-2">
                            <dt class="text-[0.66rem] text-[var(--text-tertiary)]">Top P</dt>
                            <dd class="font-mono text-[0.8rem] font-semibold">{{ $cfg->top_p }}</dd>
                        </div>
                        <div class="rounded-lg bg-[var(--surface-sunken)] p-2">
                            <dt class="text-[0.66rem] text-[var(--text-tertiary)]">Max Tok</dt>
                            <dd class="font-mono text-[0.8rem] font-semibold">{{ number_format($cfg->max_tokens) }}</dd>
                        </div>
                        <div class="rounded-lg bg-[var(--surface-sunken)] p-2">
                            <dt class="text-[0.66rem] text-[var(--text-tertiary)]">Timeout</dt>
                            <dd class="font-mono text-[0.8rem] font-semibold">{{ $cfg->timeout_ms }}ms</dd>
                        </div>
                        <div class="rounded-lg bg-[var(--surface-sunken)] p-2 col-span-2 sm:col-span-1">
                            <dt class="text-[0.66rem] text-[var(--text-tertiary)]">Retries</dt>
                            <dd class="font-mono text-[0.8rem] font-semibold">{{ $cfg->retry_attempts }}</dd>
                        </div>
                    </dl>

                    @if ($cfg->extra_params)
                        <pre class="mt-3 rounded-lg border border-[var(--border-subtle)] bg-[var(--surface-sunken)] p-3 font-mono text-[0.74rem] overflow-x-auto text-[var(--text-secondary)]"><code>{{ json_encode($cfg->extra_params, JSON_PRETTY_PRINT) }}</code></pre>
                    @endif
                </div>

                <div class="pt-3 border-t border-[var(--border-subtle)] flex items-center justify-between gap-3">
                    <span class="text-[0.74rem] text-[var(--text-tertiary)]">Updated by {{ $cfg->updater?->name ?? 'System' }}</span>
                    @if (auth()->user()->canManageConfigs())
                        <div class="flex items-center gap-2">
                            <button type="button" class="dc-btn-secondary !py-1.5 !px-2.5 !text-xs" data-modal-open="editConfigModal-{{ $cfg->id }}">Edit</button>
                            @if (auth()->user()->canDeleteRecords())
                                <form method="POST" action="{{ route('dashboard.configs.destroy', $cfg) }}" onsubmit="return confirm('Delete configuration {{ $cfg->name }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="dc-btn-danger">Delete</button>
                                </form>
                            @endif
                        </div>
                    @endif
                </div>
            </article>
        @empty
            <div class="surface-card lg:col-span-2 p-10 text-center text-[var(--text-tertiary)]">No configurations found.</div>
        @endforelse
    </div>

    @if ($configs->hasPages())
        <div>{{ $configs->links() }}</div>
    @endif

    @if (auth()->user()->canManageConfigs())
        <div id="createConfigModal" class="dc-modal-backdrop" {{ request()->query('create') ? '' : 'hidden' }}>
            <div class="dc-modal-panel p-6">
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-lg font-bold text-[var(--text-primary)]">New Configuration</h2>
                    <button type="button" class="dc-btn-secondary !py-1 !px-2.5 !text-xs" data-modal-close>Close</button>
                </div>
                <form method="POST" action="{{ route('dashboard.configs.store') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="dc-label">Configuration name</label>
                        <input name="name" type="text" class="dc-input" placeholder="Enterprise Low-Temp Policy" required>
                    </div>
                    <div class="grid sm:grid-cols-2 gap-3">
                        <div>
                            <label class="dc-label">Model</label>
                            <select name="ai_model_id" class="dc-select" required>
                                @foreach ($models as $m)
                                    <option value="{{ $m->id }}">{{ $m->slug }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="dc-label">Endpoint (optional)</label>
                            <select name="api_endpoint_id" class="dc-select">
                                <option value="">None</option>
                                @foreach ($endpoints as $ep)
                                    <option value="{{ $ep->id }}">{{ $ep->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="grid sm:grid-cols-5 gap-2.5">
                        <div>
                            <label class="dc-label">Temp</label>
                            <input name="temperature" type="number" step="0.01" min="0" max="2" value="0.20" class="dc-input font-mono" required>
                        </div>
                        <div>
                            <label class="dc-label">Top P</label>
                            <input name="top_p" type="number" step="0.01" min="0" max="1" value="0.90" class="dc-input font-mono" required>
                        </div>
                        <div>
                            <label class="dc-label">Max Tok</label>
                            <input name="max_tokens" type="number" min="64" max="128000" value="2048" class="dc-input font-mono" required>
                        </div>
                        <div>
                            <label class="dc-label">Timeout</label>
                            <input name="timeout_ms" type="number" min="500" max="120000" value="15000" class="dc-input font-mono" required>
                        </div>
                        <div>
                            <label class="dc-label">Retries</label>
                            <input name="retry_attempts" type="number" min="0" max="5" value="2" class="dc-input font-mono" required>
                        </div>
                    </div>
                    <div>
                        <label class="dc-label">Additional JSON parameters (optional)</label>
                        <textarea name="extra_params_json" rows="3" class="dc-textarea font-mono text-[0.78rem]" placeholder='{"stream": true}'></textarea>
                    </div>
                    <label class="inline-flex items-center gap-2 text-[0.82rem] text-[var(--text-secondary)]">
                        <input type="checkbox" name="is_active" value="1" checked class="rounded">
                        <span>Configuration active</span>
                    </label>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" class="dc-btn-secondary" data-modal-close>Cancel</button>
                        <button type="submit" class="dc-btn-primary">Save Configuration</button>
                    </div>
                </form>
            </div>
        </div>

        @foreach ($configs as $cfg)
            <div id="editConfigModal-{{ $cfg->id }}" class="dc-modal-backdrop" hidden>
                <div class="dc-modal-panel p-6">
                    <div class="flex items-center justify-between mb-5">
                        <h2 class="text-lg font-bold text-[var(--text-primary)]">Edit {{ $cfg->name }} (v{{ $cfg->revision }} → v{{ $cfg->revision + 1 }})</h2>
                        <button type="button" class="dc-btn-secondary !py-1 !px-2.5 !text-xs" data-modal-close>Close</button>
                    </div>
                    <form method="POST" action="{{ route('dashboard.configs.update', $cfg) }}" class="space-y-4">
                        @csrf
                        @method('PUT')
                        <div>
                            <label class="dc-label">Configuration name</label>
                            <input name="name" type="text" value="{{ $cfg->name }}" class="dc-input" required>
                        </div>
                        <div class="grid sm:grid-cols-2 gap-3">
                            <div>
                                <label class="dc-label">Model</label>
                                <select name="ai_model_id" class="dc-select" required>
                                    @foreach ($models as $m)
                                        <option value="{{ $m->id }}" @selected($cfg->ai_model_id === $m->id)>{{ $m->slug }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="dc-label">Endpoint (optional)</label>
                                <select name="api_endpoint_id" class="dc-select">
                                    <option value="">None</option>
                                    @foreach ($endpoints as $ep)
                                        <option value="{{ $ep->id }}" @selected($cfg->api_endpoint_id === $ep->id)>{{ $ep->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="grid sm:grid-cols-5 gap-2.5">
                            <div>
                                <label class="dc-label">Temp</label>
                                <input name="temperature" type="number" step="0.01" min="0" max="2" value="{{ $cfg->temperature }}" class="dc-input font-mono" required>
                            </div>
                            <div>
                                <label class="dc-label">Top P</label>
                                <input name="top_p" type="number" step="0.01" min="0" max="1" value="{{ $cfg->top_p }}" class="dc-input font-mono" required>
                            </div>
                            <div>
                                <label class="dc-label">Max Tok</label>
                                <input name="max_tokens" type="number" min="64" max="128000" value="{{ $cfg->max_tokens }}" class="dc-input font-mono" required>
                            </div>
                            <div>
                                <label class="dc-label">Timeout</label>
                                <input name="timeout_ms" type="number" min="500" max="120000" value="{{ $cfg->timeout_ms }}" class="dc-input font-mono" required>
                            </div>
                            <div>
                                <label class="dc-label">Retries</label>
                                <input name="retry_attempts" type="number" min="0" max="5" value="{{ $cfg->retry_attempts }}" class="dc-input font-mono" required>
                            </div>
                        </div>
                        <div>
                            <label class="dc-label">Additional JSON parameters</label>
                            <textarea name="extra_params_json" rows="3" class="dc-textarea font-mono text-[0.78rem]">{{ $cfg->extra_params ? json_encode($cfg->extra_params, JSON_PRETTY_PRINT) : '' }}</textarea>
                        </div>
                        <label class="inline-flex items-center gap-2 text-[0.82rem] text-[var(--text-secondary)]">
                            <input type="checkbox" name="is_active" value="1" @checked($cfg->is_active) class="rounded">
                            <span>Configuration active</span>
                        </label>
                        <div class="flex justify-end gap-2 pt-2">
                            <button type="button" class="dc-btn-secondary" data-modal-close>Cancel</button>
                            <button type="submit" class="dc-btn-primary">Save Revision v{{ $cfg->revision + 1 }}</button>
                        </div>
                    </form>
                </div>
            </div>
        @endforeach
    @endif
@endsection
