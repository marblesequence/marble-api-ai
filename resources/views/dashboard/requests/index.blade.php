@extends('layouts.dashboard')

@section('title', 'Inference Requests')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-3.5">
            <span class="grid place-items-center size-11 rounded-xl bg-[#14201c] p-1.5 shrink-0"><img src="{{ asset('images/modules/inference-request-history.png') }}" alt="Inference Requests" class="size-full object-contain"></span>
            <div>
                <h1 class="text-xl font-extrabold tracking-tight text-[var(--text-primary)]">Inference Request History</h1>
                <p class="text-[0.84rem] text-[var(--text-tertiary)]">Searchable audit ledger of request IDs, latencies, token counts, and HTTP statuses.</p>
            </div>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('dashboard.requests.export', request()->only(['model_id', 'status_code', 'environment'])) }}" class="dc-btn-secondary">Export CSV</a>
            @if (auth()->user()->canLogRequests())
                <button type="button" class="dc-btn-primary" data-modal-open="createRequestModal">Log Request</button>
            @endif
        </div>
    </div>

    <!-- Summary Strip -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
        <div class="surface-card p-4">
            <p class="text-[0.74rem] text-[var(--text-tertiary)]">Filtered Records</p>
            <p class="mt-1 text-xl font-extrabold tabular-nums text-[var(--text-primary)]">{{ number_format($summary['count']) }}</p>
        </div>
        <div class="surface-card p-4">
            <p class="text-[0.74rem] text-[var(--text-tertiary)]">2xx Responses</p>
            <p class="mt-1 text-xl font-extrabold tabular-nums text-primary-600 dark:text-primary-400">{{ number_format($summary['ok_count']) }}</p>
        </div>
        <div class="surface-card p-4">
            <p class="text-[0.74rem] text-[var(--text-tertiary)]">Average Latency</p>
            <p class="mt-1 text-xl font-extrabold tabular-nums text-[var(--text-primary)]">{{ $summary['avg_latency'] }} ms</p>
        </div>
        <div class="surface-card p-4">
            <p class="text-[0.74rem] text-[var(--text-tertiary)]">Total Tokens</p>
            <p class="mt-1 text-xl font-extrabold tabular-nums text-[var(--text-primary)]">{{ number_format($summary['total_tokens']) }}</p>
        </div>
    </div>

    <form method="GET" action="{{ route('dashboard.requests.index') }}" class="surface-card p-4 grid grid-cols-1 sm:grid-cols-5 gap-3">
        <input type="search" name="search" value="{{ $search }}" placeholder="Search request ID..." class="dc-input">
        <select name="model_id" class="dc-select">
            <option value="">All models</option>
            @foreach ($models as $m)
                <option value="{{ $m->id }}" @selected((string) $modelId === (string) $m->id)>{{ $m->slug }}</option>
            @endforeach
        </select>
        <select name="status_code" class="dc-select">
            <option value="">All HTTP statuses</option>
            @foreach ([200, 201, 400, 401, 429, 500, 503] as $code)
                <option value="{{ $code }}" @selected((string) $statusCode === (string) $code)>{{ $code }}</option>
            @endforeach
        </select>
        <select name="environment" class="dc-select">
            <option value="">All environments</option>
            <option value="production" @selected($environment === 'production')>Production</option>
            <option value="staging" @selected($environment === 'staging')>Staging</option>
            <option value="development" @selected($environment === 'development')>Development</option>
        </select>
        <button type="submit" class="dc-btn-secondary">Apply Filters</button>
    </form>

    <div class="surface-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="dc-table">
                <thead>
                    <tr>
                        <th>Request ID</th>
                        <th>Model</th>
                        <th>Endpoint</th>
                        <th>API Key</th>
                        <th>Env</th>
                        <th>Latency</th>
                        <th>Tokens</th>
                        <th>Status</th>
                        <th>Timestamp (UTC)</th>
                        @if (auth()->user()->canDeleteRecords())
                            <th class="text-right">Action</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($requests as $req)
                        <tr>
                            <td class="font-mono text-[0.76rem] font-medium text-[var(--text-primary)]">{{ $req->request_uid }}</td>
                            <td class="font-mono text-[0.75rem]">{{ $req->model?->slug ?? '-' }}</td>
                            <td class="text-[0.78rem] text-[var(--text-secondary)]">{{ $req->endpoint?->name ?? '-' }}</td>
                            <td class="font-mono text-[0.74rem] text-[var(--text-tertiary)]">{{ $req->apiKey?->key_prefix ?? '-' }}</td>
                            <td><span class="dc-badge dc-badge-neutral">{{ ucfirst($req->environment) }}</span></td>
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
                            <td class="font-mono text-[0.73rem] text-[var(--text-tertiary)]">{{ $req->requested_at?->format('Y-m-d H:i') }}</td>
                            @if (auth()->user()->canDeleteRecords())
                                <td class="text-right">
                                    <form method="POST" action="{{ route('dashboard.requests.destroy', $req) }}" onsubmit="return confirm('Delete request record {{ $req->request_uid }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="dc-btn-danger">Delete</button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr><td colspan="10" class="text-center py-10 text-[var(--text-tertiary)]">No inference request records found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($requests->hasPages())
            <div class="px-5 py-3 border-t border-[var(--border-subtle)]">{{ $requests->links() }}</div>
        @endif
    </div>

    @if (auth()->user()->canLogRequests())
        <div id="createRequestModal" class="dc-modal-backdrop" {{ request()->query('create') ? '' : 'hidden' }}>
            <div class="dc-modal-panel p-6">
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-lg font-bold text-[var(--text-primary)]">Log Inference Request</h2>
                    <button type="button" class="dc-btn-secondary !py-1 !px-2.5 !text-xs" data-modal-close>Close</button>
                </div>
                <form method="POST" action="{{ route('dashboard.requests.store') }}" class="space-y-4">
                    @csrf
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
                    <div class="grid sm:grid-cols-2 gap-3">
                        <div>
                            <label class="dc-label">API Key (optional)</label>
                            <select name="api_key_id" class="dc-select">
                                <option value="">None</option>
                                @foreach ($keys as $k)
                                    <option value="{{ $k->id }}">{{ $k->name }} ({{ $k->key_prefix }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="dc-label">Environment</label>
                            <select name="environment" class="dc-select" required>
                                <option value="production">Production</option>
                                <option value="staging">Staging</option>
                                <option value="development">Development</option>
                            </select>
                        </div>
                    </div>
                    <div class="grid sm:grid-cols-4 gap-3">
                        <div>
                            <label class="dc-label">Status</label>
                            <select name="status_code" class="dc-select" required>
                                @foreach ([200, 201, 400, 401, 429, 500, 503] as $code)
                                    <option value="{{ $code }}">{{ $code }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="dc-label">Latency (ms)</label>
                            <input name="latency_ms" type="number" value="142" min="1" class="dc-input font-mono" required>
                        </div>
                        <div>
                            <label class="dc-label">Prompt tokens</label>
                            <input name="prompt_tokens" type="number" value="240" min="0" class="dc-input font-mono" required>
                        </div>
                        <div>
                            <label class="dc-label">Completion</label>
                            <input name="completion_tokens" type="number" value="180" min="0" class="dc-input font-mono" required>
                        </div>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" class="dc-btn-secondary" data-modal-close>Cancel</button>
                        <button type="submit" class="dc-btn-primary">Record Request</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
@endsection
