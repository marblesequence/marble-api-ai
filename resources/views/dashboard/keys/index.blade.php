@extends('layouts.dashboard')

@section('title', 'API Keys')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-3.5">
            <span class="grid place-items-center size-11 rounded-xl bg-[#14201c] p-1.5 shrink-0"><img src="{{ asset('images/modules/api-key-management.png') }}" alt="API Keys" class="size-full object-contain"></span>
            <div>
                <h1 class="text-xl font-extrabold tracking-tight text-[var(--text-primary)]">API Key Management</h1>
                <p class="text-[0.84rem] text-[var(--text-tertiary)]">Issue hashed credentials with owner attribution, rate limits, and activation toggles.</p>
            </div>
        </div>
        @if (auth()->user()->canManageKeys())
            <button type="button" class="dc-btn-primary" data-modal-open="createKeyModal">Issue API Key</button>
        @endif
    </div>

    <form method="GET" action="{{ route('dashboard.keys.index') }}" class="surface-card p-4 grid grid-cols-1 sm:grid-cols-4 gap-3">
        <input type="search" name="search" value="{{ $search }}" placeholder="Search name, prefix, owner..." class="dc-input sm:col-span-2">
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
                <option value="revoked" @selected($status === 'revoked')>Revoked</option>
            </select>
            <button type="submit" class="dc-btn-secondary">Filter</button>
        </div>
    </form>

    <div class="surface-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="dc-table">
                <thead>
                    <tr>
                        <th>Key Name</th>
                        <th>Prefix</th>
                        <th>Owner</th>
                        <th>Env</th>
                        <th>Rate Limit</th>
                        <th>Requests</th>
                        <th>Status</th>
                        @if (auth()->user()->canManageKeys())
                            <th class="text-right">Actions</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($keys as $key)
                        <tr>
                            <th scope="row" class="text-left">
                                <p class="font-semibold text-[var(--text-primary)]">{{ $key->name }}</p>
                                <p class="text-[0.74rem] font-normal text-[var(--text-tertiary)]">{{ $key->description ?: 'No description' }}</p>
                            </th>
                            <td class="font-mono text-[0.78rem] text-[var(--text-primary)]">{{ $key->key_prefix }}</td>
                            <td>
                                <p class="text-[0.8rem] text-[var(--text-primary)]">{{ $key->owner_name }}</p>
                                <p class="text-[0.72rem] text-[var(--text-tertiary)]">{{ $key->owner_email }}</p>
                            </td>
                            <td><span class="dc-badge dc-badge-neutral">{{ ucfirst($key->environment) }}</span></td>
                            <td class="font-mono text-[0.76rem]">{{ number_format($key->rate_limit_rpm) }} rpm</td>
                            <td class="tabular-nums">{{ $key->inference_requests_count }}</td>
                            <td>
                                @if ($key->is_active)
                                    <span class="dc-badge dc-badge-success">Active</span>
                                @else
                                    <span class="dc-badge dc-badge-danger">Revoked</span>
                                @endif
                            </td>
                            @if (auth()->user()->canManageKeys())
                                <td class="text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        <form method="POST" action="{{ route('dashboard.keys.toggle', $key) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="dc-btn-secondary !py-1.5 !px-2.5 !text-xs">
                                                {{ $key->is_active ? 'Revoke' : 'Activate' }}
                                            </button>
                                        </form>
                                        @if (auth()->user()->canDeleteKey($key))
                                            <form method="POST" action="{{ route('dashboard.keys.destroy', $key) }}" onsubmit="return confirm('Delete API key {{ $key->name }}?');">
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
                        <tr><td colspan="8" class="text-center py-10 text-[var(--text-tertiary)]">No API keys match the current filters.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($keys->hasPages())
            <div class="px-5 py-3 border-t border-[var(--border-subtle)]">{{ $keys->links() }}</div>
        @endif
    </div>

    @if (auth()->user()->canManageKeys())
        <div id="createKeyModal" class="dc-modal-backdrop" {{ request()->query('create') ? '' : 'hidden' }}>
            <div class="dc-modal-panel p-6">
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-lg font-bold text-[var(--text-primary)]">Issue New API Key</h2>
                    <button type="button" class="dc-btn-secondary !py-1 !px-2.5 !text-xs" data-modal-close>Close</button>
                </div>
                <form method="POST" action="{{ route('dashboard.keys.store') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="dc-label">Key name</label>
                        <input name="name" type="text" class="dc-input" placeholder="Production Billing Service" required>
                    </div>
                    <div class="grid sm:grid-cols-2 gap-3">
                        <div>
                            <label class="dc-label">Owner name</label>
                            <input name="owner_name" type="text" value="{{ auth()->user()->name }}" class="dc-input" required>
                        </div>
                        <div>
                            <label class="dc-label">Owner email</label>
                            <input name="owner_email" type="email" value="{{ auth()->user()->email }}" class="dc-input" required>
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
                            <label class="dc-label">Rate limit (RPM)</label>
                            <input name="rate_limit_rpm" type="number" value="600" min="10" class="dc-input font-mono" required>
                        </div>
                        <div>
                            <label class="dc-label">Expires (optional)</label>
                            <input name="expires_at" type="date" class="dc-input">
                        </div>
                    </div>
                    <div>
                        <label class="dc-label">Description</label>
                        <textarea name="description" rows="2" class="dc-textarea" placeholder="Where and how this credential will be used..."></textarea>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" class="dc-btn-secondary" data-modal-close>Cancel</button>
                        <button type="submit" class="dc-btn-primary">Generate Key</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
@endsection
