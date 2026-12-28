@extends('layouts.dashboard')

@section('title', 'API Endpoints')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-3.5">
            <span class="grid place-items-center size-11 rounded-xl bg-[#14201c] p-1.5 shrink-0"><img src="{{ asset('images/modules/api-endpoint-management.png') }}" alt="API Endpoints" class="size-full object-contain"></span>
            <div>
                <h1 class="text-xl font-extrabold tracking-tight text-[var(--text-primary)]">API Endpoint Management</h1>
                <p class="text-[0.84rem] text-[var(--text-tertiary)]">Configure endpoint URLs, model bindings, environments, regions, and health status.</p>
            </div>
        </div>
        @if (auth()->user()->canManageEndpoints())
            <button type="button" class="dc-btn-primary" data-modal-open="createEndpointModal">Add Endpoint</button>
        @endif
    </div>

    <form method="GET" action="{{ route('dashboard.endpoints.index') }}" class="surface-card p-4 grid grid-cols-1 sm:grid-cols-4 gap-3">
        <input type="search" name="search" value="{{ $search }}" placeholder="Search name, URL, region..." class="dc-input sm:col-span-2">
        <select name="environment" class="dc-select">
            <option value="">All environments</option>
            <option value="production" @selected($environment === 'production')>Production</option>
            <option value="staging" @selected($environment === 'staging')>Staging</option>
            <option value="development" @selected($environment === 'development')>Development</option>
        </select>
        <div class="flex gap-2">
            <select name="status" class="dc-select">
                <option value="">All status</option>
                <option value="active" @selected($status === 'active')>Active</option>
                <option value="degraded" @selected($status === 'degraded')>Degraded</option>
                <option value="inactive" @selected($status === 'inactive')>Inactive</option>
            </select>
            <button type="submit" class="dc-btn-secondary">Filter</button>
        </div>
    </form>

    <div class="surface-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="dc-table">
                <thead>
                    <tr>
                        <th>Endpoint</th>
                        <th>Bound Model</th>
                        <th>Env</th>
                        <th>Region</th>
                        <th>Target Latency</th>
                        <th>Requests</th>
                        <th>Status</th>
                        @if (auth()->user()->canManageEndpoints())
                            <th class="text-right">Actions</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($endpoints as $ep)
                        <tr>
                            <th scope="row" class="text-left">
                                <p class="font-semibold text-[var(--text-primary)]">{{ $ep->name }}</p>
                                <p class="font-mono text-[0.72rem] font-normal text-[var(--text-tertiary)]">{{ $ep->http_method }} {{ $ep->url }}</p>
                            </th>
                            <td class="font-mono text-[0.76rem] text-[var(--text-secondary)]">{{ $ep->model?->slug ?? '-' }}</td>
                            <td><span class="dc-badge dc-badge-neutral">{{ ucfirst($ep->environment) }}</span></td>
                            <td class="font-mono text-[0.76rem]">{{ $ep->region }}</td>
                            <td class="tabular-nums">{{ $ep->target_latency_ms }} ms</td>
                            <td class="tabular-nums">{{ $ep->inference_requests_count }}</td>
                            <td>
                                @if ($ep->status === 'active')
                                    <span class="dc-badge dc-badge-success">Active</span>
                                @elseif ($ep->status === 'degraded')
                                    <span class="dc-badge dc-badge-warning">Degraded</span>
                                @else
                                    <span class="dc-badge dc-badge-neutral">Inactive</span>
                                @endif
                            </td>
                            @if (auth()->user()->canManageEndpoints())
                                <td class="text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        <button type="button" class="dc-btn-secondary !py-1.5 !px-2.5 !text-xs" data-modal-open="editEndpointModal-{{ $ep->id }}">Edit</button>
                                        @if (auth()->user()->canDeleteRecords())
                                            <form method="POST" action="{{ route('dashboard.endpoints.destroy', $ep) }}" onsubmit="return confirm('Delete endpoint {{ $ep->name }}?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dc-btn-danger">Delete</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center py-10 text-[var(--text-tertiary)]">No endpoints match the current filters.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($endpoints->hasPages())
            <div class="px-5 py-3 border-t border-[var(--border-subtle)]">{{ $endpoints->links() }}</div>
        @endif
    </div>

    @if (auth()->user()->canManageEndpoints())
        <div id="createEndpointModal" class="dc-modal-backdrop" {{ request()->query('create') ? '' : 'hidden' }}>
            <div class="dc-modal-panel p-6">
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-lg font-bold text-[var(--text-primary)]">Add API Endpoint</h2>
                    <button type="button" class="dc-btn-secondary !py-1 !px-2.5 !text-xs" data-modal-close>Close</button>
                </div>
                <form method="POST" action="{{ route('dashboard.endpoints.store') }}" class="space-y-4">
                    @csrf
                    <div class="grid sm:grid-cols-2 gap-3">
                        <div>
                            <label class="dc-label">Endpoint name</label>
                            <input name="name" type="text" class="dc-input" placeholder="chat-completions-eu" required>
                        </div>
                        <div>
                            <label class="dc-label">Bound model</label>
                            <select name="ai_model_id" class="dc-select" required>
                                @foreach ($models as $m)
                                    <option value="{{ $m->id }}">{{ $m->slug }} ({{ $m->version }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="grid sm:grid-cols-[0.3fr_0.7fr] gap-3">
                        <div>
                            <label class="dc-label">Method</label>
                            <select name="http_method" class="dc-select" required>
                                <option value="POST">POST</option>
                                <option value="GET">GET</option>
                                <option value="PUT">PUT</option>
                            </select>
                        </div>
                        <div>
                            <label class="dc-label">Endpoint URL</label>
                            <input name="url" type="url" class="dc-input font-mono" placeholder="https://api.marblesequence.com/v1/..." required>
                        </div>
                    </div>
                    <div class="grid sm:grid-cols-3 gap-3">
                        <div>
                            <label class="dc-label">Environment</label>
                            <select name="environment" class="dc-select" required>
                                <option value="production">Production</option>
                                <option value="staging">Staging</option>
                                <option value="development">Development</option>
                            </select>
                        </div>
                        <div>
                            <label class="dc-label">Region</label>
                            <input name="region" type="text" value="us-west-1" class="dc-input font-mono" required>
                        </div>
                        <div>
                            <label class="dc-label">Target latency (ms)</label>
                            <input name="target_latency_ms" type="number" value="150" min="10" class="dc-input font-mono" required>
                        </div>
                    </div>
                    <div>
                        <label class="dc-label">Status</label>
                        <select name="status" class="dc-select" required>
                            <option value="active">Active</option>
                            <option value="degraded">Degraded</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                    <div>
                        <label class="dc-label">Description</label>
                        <textarea name="description" rows="2" class="dc-textarea"></textarea>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" class="dc-btn-secondary" data-modal-close>Cancel</button>
                        <button type="submit" class="dc-btn-primary">Save Endpoint</button>
                    </div>
                </form>
            </div>
        </div>

        @foreach ($endpoints as $ep)
            <div id="editEndpointModal-{{ $ep->id }}" class="dc-modal-backdrop" hidden>
                <div class="dc-modal-panel p-6">
                    <div class="flex items-center justify-between mb-5">
                        <h2 class="text-lg font-bold text-[var(--text-primary)]">Edit {{ $ep->name }}</h2>
                        <button type="button" class="dc-btn-secondary !py-1 !px-2.5 !text-xs" data-modal-close>Close</button>
                    </div>
                    <form method="POST" action="{{ route('dashboard.endpoints.update', $ep) }}" class="space-y-4">
                        @csrf
                        @method('PUT')
                        <div class="grid sm:grid-cols-2 gap-3">
                            <div>
                                <label class="dc-label">Endpoint name</label>
                                <input name="name" type="text" value="{{ $ep->name }}" class="dc-input" required>
                            </div>
                            <div>
                                <label class="dc-label">Bound model</label>
                                <select name="ai_model_id" class="dc-select" required>
                                    @foreach ($models as $m)
                                        <option value="{{ $m->id }}" @selected($ep->ai_model_id === $m->id)>{{ $m->slug }} ({{ $m->version }})</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="grid sm:grid-cols-[0.3fr_0.7fr] gap-3">
                            <div>
                                <label class="dc-label">Method</label>
                                <select name="http_method" class="dc-select" required>
                                    @foreach (['POST', 'GET', 'PUT'] as $method)
                                        <option value="{{ $method }}" @selected($ep->http_method === $method)>{{ $method }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="dc-label">Endpoint URL</label>
                                <input name="url" type="url" value="{{ $ep->url }}" class="dc-input font-mono" required>
                            </div>
                        </div>
                        <div class="grid sm:grid-cols-3 gap-3">
                            <div>
                                <label class="dc-label">Environment</label>
                                <select name="environment" class="dc-select" required>
                                    @foreach (['production', 'staging', 'development'] as $env)
                                        <option value="{{ $env }}" @selected($ep->environment === $env)>{{ ucfirst($env) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="dc-label">Region</label>
                                <input name="region" type="text" value="{{ $ep->region }}" class="dc-input font-mono" required>
                            </div>
                            <div>
                                <label class="dc-label">Target latency (ms)</label>
                                <input name="target_latency_ms" type="number" value="{{ $ep->target_latency_ms }}" min="10" class="dc-input font-mono" required>
                            </div>
                        </div>
                        <div>
                            <label class="dc-label">Status</label>
                            <select name="status" class="dc-select" required>
                                @foreach (['active', 'degraded', 'inactive'] as $st)
                                    <option value="{{ $st }}" @selected($ep->status === $st)>{{ ucfirst($st) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="dc-label">Description</label>
                            <textarea name="description" rows="2" class="dc-textarea">{{ $ep->description }}</textarea>
                        </div>
                        <div class="flex justify-end gap-2 pt-2">
                            <button type="button" class="dc-btn-secondary" data-modal-close>Cancel</button>
                            <button type="submit" class="dc-btn-primary">Update Endpoint</button>
                        </div>
                    </form>
                </div>
            </div>
        @endforeach
    @endif
@endsection
