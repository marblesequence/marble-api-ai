@extends('layouts.dashboard')

@section('title', 'Search Results')

@section('content')
    <div>
        <h1 class="text-xl font-extrabold tracking-tight text-[var(--text-primary)]">Global Search</h1>
        <p class="text-[0.84rem] text-[var(--text-tertiary)]">
            @if ($q !== '')
                Showing matches for <strong class="text-[var(--text-primary)]">"{{ $q }}"</strong>
            @else
                Enter a keyword in the header search bar (or press Ctrl+K) to search across all modules.
            @endif
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        <div class="surface-card p-5">
            <h2 class="text-[0.95rem] font-bold mb-3">Models ({{ $models->count() }})</h2>
            <ul class="space-y-2 text-[0.83rem]">
                @forelse ($models as $m)
                    <li class="flex items-center justify-between gap-2 border-b border-[var(--border-subtle)] pb-2 last:border-0">
                        <a href="{{ route('dashboard.models.index', ['search' => $m->slug]) }}" class="font-semibold text-primary-600 dark:text-primary-400 hover:underline">{{ $m->name }}</a>
                        <span class="font-mono text-[0.74rem] text-[var(--text-tertiary)]">{{ $m->slug }}</span>
                    </li>
                @empty
                    <li class="text-[var(--text-tertiary)]">No matching models.</li>
                @endforelse
            </ul>
        </div>

        <div class="surface-card p-5">
            <h2 class="text-[0.95rem] font-bold mb-3">API Endpoints ({{ $endpoints->count() }})</h2>
            <ul class="space-y-2 text-[0.83rem]">
                @forelse ($endpoints as $ep)
                    <li class="flex items-center justify-between gap-2 border-b border-[var(--border-subtle)] pb-2 last:border-0">
                        <a href="{{ route('dashboard.endpoints.index', ['search' => $ep->name]) }}" class="font-semibold text-primary-600 dark:text-primary-400 hover:underline">{{ $ep->name }}</a>
                        <span class="font-mono text-[0.74rem] text-[var(--text-tertiary)]">{{ $ep->region }}</span>
                    </li>
                @empty
                    <li class="text-[var(--text-tertiary)]">No matching endpoints.</li>
                @endforelse
            </ul>
        </div>

        <div class="surface-card p-5">
            <h2 class="text-[0.95rem] font-bold mb-3">API Keys ({{ $keys->count() }})</h2>
            <ul class="space-y-2 text-[0.83rem]">
                @forelse ($keys as $k)
                    <li class="flex items-center justify-between gap-2 border-b border-[var(--border-subtle)] pb-2 last:border-0">
                        <a href="{{ route('dashboard.keys.index', ['search' => $k->name]) }}" class="font-semibold text-primary-600 dark:text-primary-400 hover:underline">{{ $k->name }}</a>
                        <span class="font-mono text-[0.74rem] text-[var(--text-tertiary)]">{{ $k->key_prefix }}</span>
                    </li>
                @empty
                    <li class="text-[var(--text-tertiary)]">No matching API keys.</li>
                @endforelse
            </ul>
        </div>

        <div class="surface-card p-5">
            <h2 class="text-[0.95rem] font-bold mb-3">Inference Requests ({{ $requests->count() }})</h2>
            <ul class="space-y-2 text-[0.83rem]">
                @forelse ($requests as $r)
                    <li class="flex items-center justify-between gap-2 border-b border-[var(--border-subtle)] pb-2 last:border-0">
                        <a href="{{ route('dashboard.requests.index', ['search' => $r->request_uid]) }}" class="font-mono text-primary-600 dark:text-primary-400 hover:underline">{{ $r->request_uid }}</a>
                        <span class="dc-badge {{ $r->status_code < 300 ? 'dc-badge-success' : 'dc-badge-warning' }}">{{ $r->status_code }}</span>
                    </li>
                @empty
                    <li class="text-[var(--text-tertiary)]">No matching requests.</li>
                @endforelse
            </ul>
        </div>
    </div>
@endsection
