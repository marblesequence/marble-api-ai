@extends('layouts.dashboard')

@section('title', 'Model Registry')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-3.5">
            <span class="grid place-items-center size-11 rounded-xl bg-[#14201c] p-1.5 shrink-0"><img src="{{ asset('images/modules/model-registry.png') }}" alt="Model Registry" class="size-full object-contain"></span>
            <div>
                <h1 class="text-xl font-extrabold tracking-tight text-[var(--text-primary)]">Model Registry</h1>
                <p class="text-[0.84rem] text-[var(--text-tertiary)]">Register AI models, versions, modalities, context windows, and owners.</p>
            </div>
        </div>
        @if (auth()->user()->canManageModels())
            <button type="button" class="dc-btn-primary" data-modal-open="createModelModal">Register Model</button>
        @endif
    </div>

    <!-- Filters -->
    <form method="GET" action="{{ route('dashboard.models.index') }}" class="surface-card p-4 grid grid-cols-1 sm:grid-cols-4 gap-3">
        <input type="search" name="search" value="{{ $search }}" placeholder="Search name, slug, owner..." class="dc-input sm:col-span-2">
        <select name="category" class="dc-select">
            <option value="">All categories</option>
            @foreach (['llm' => 'LLM', 'code' => 'Code', 'vision' => 'Vision', 'embed' => 'Embeddings'] as $k => $lbl)
                <option value="{{ $k }}" @selected($category === $k)>{{ $lbl }}</option>
            @endforeach
        </select>
        <div class="flex gap-2">
            <select name="status" class="dc-select">
                <option value="">All status</option>
                <option value="active" @selected($status === 'active')>Active</option>
                <option value="staging" @selected($status === 'staging')>Staging</option>
                <option value="deprecated" @selected($status === 'deprecated')>Deprecated</option>
            </select>
            <button type="submit" class="dc-btn-secondary">Filter</button>
        </div>
    </form>

    <!-- Table -->
    <div class="surface-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="dc-table">
                <thead>
                    <tr>
                        <th>Model</th>
                        <th>Version</th>
                        <th>Category</th>
                        <th>Owner</th>
                        <th>Context</th>
                        <th>Endpoints</th>
                        <th>Requests</th>
                        <th>Status</th>
                        @if (auth()->user()->canManageModels())
                            <th class="text-right">Actions</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($models as $m)
                        <tr>
                            <th scope="row" class="text-left">
                                <p class="font-semibold text-[var(--text-primary)]">{{ $m->name }}</p>
                                <p class="font-mono text-[0.74rem] font-normal text-[var(--text-tertiary)]">{{ $m->slug }}</p>
                            </th>
                            <td><span class="dc-badge dc-badge-neutral font-mono">{{ $m->version }}</span></td>
                            <td>{{ $m->categoryLabel() }}</td>
                            <td class="text-[var(--text-secondary)]">{{ $m->owner }}</td>
                            <td class="font-mono text-[0.78rem]">{{ $m->formattedContext() }}</td>
                            <td class="tabular-nums">{{ $m->endpoints_count }}</td>
                            <td class="tabular-nums">{{ $m->inference_requests_count }}</td>
                            <td>
                                @if ($m->status === 'active')
                                    <span class="dc-badge dc-badge-success">Active</span>
                                @elseif ($m->status === 'staging')
                                    <span class="dc-badge dc-badge-warning">Staging</span>
                                @else
                                    <span class="dc-badge dc-badge-neutral">Deprecated</span>
                                @endif
                            </td>
                            @if (auth()->user()->canManageModels())
                                <td class="text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        <button type="button" class="dc-btn-secondary !py-1.5 !px-2.5 !text-xs" data-modal-open="editModelModal-{{ $m->id }}">Edit</button>
                                        @if (auth()->user()->canDeleteRecords())
                                            <form method="POST" action="{{ route('dashboard.models.destroy', $m) }}" onsubmit="return confirm('Delete model {{ $m->slug }}?');">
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
                        <tr><td colspan="9" class="text-center py-10 text-[var(--text-tertiary)]">No models match the current filters.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($models->hasPages())
            <div class="px-5 py-3 border-t border-[var(--border-subtle)]">{{ $models->links() }}</div>
        @endif
    </div>

    @if (auth()->user()->canManageModels())
        <!-- Create Modal -->
        <div id="createModelModal" class="dc-modal-backdrop" {{ request()->query('create') ? '' : 'hidden' }}>
            <div class="dc-modal-panel p-6">
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-lg font-bold text-[var(--text-primary)]">Register Model</h2>
                    <button type="button" class="dc-btn-secondary !py-1 !px-2.5 !text-xs" data-modal-close>Close</button>
                </div>
                <form method="POST" action="{{ route('dashboard.models.store') }}" class="space-y-4">
                    @csrf
                    <div class="grid sm:grid-cols-2 gap-3">
                        <div>
                            <label class="dc-label">Display name</label>
                            <input name="name" type="text" class="dc-input" placeholder="Llama 3.3 70B Instruct" required>
                        </div>
                        <div>
                            <label class="dc-label">Model slug</label>
                            <input name="slug" type="text" class="dc-input font-mono" placeholder="ms-llama-3-70b" required>
                        </div>
                    </div>
                    <div class="grid sm:grid-cols-3 gap-3">
                        <div>
                            <label class="dc-label">Version</label>
                            <input name="version" type="text" value="v1.0.0" class="dc-input font-mono" required>
                        </div>
                        <div>
                            <label class="dc-label">Category</label>
                            <select name="category" class="dc-select" required>
                                <option value="llm">LLM</option>
                                <option value="code">Code</option>
                                <option value="vision">Vision</option>
                                <option value="embed">Embeddings</option>
                            </select>
                        </div>
                        <div>
                            <label class="dc-label">Status</label>
                            <select name="status" class="dc-select" required>
                                <option value="active">Active</option>
                                <option value="staging">Staging</option>
                                <option value="deprecated">Deprecated</option>
                            </select>
                        </div>
                    </div>
                    <div class="grid sm:grid-cols-2 gap-3">
                        <div>
                            <label class="dc-label">Owner / Team</label>
                            <input name="owner" type="text" class="dc-input" placeholder="Core Inference Team" required>
                        </div>
                        <div>
                            <label class="dc-label">Context window</label>
                            <input name="context_window" type="number" value="32000" min="512" class="dc-input font-mono" required>
                        </div>
                    </div>
                    <div>
                        <label class="dc-label">Serving runtime</label>
                        <input name="proposed_runtime" type="text" class="dc-input" placeholder="TensorRT-LLM / Triton">
                    </div>
                    <div>
                        <label class="dc-label">Description</label>
                        <textarea name="description" rows="3" class="dc-textarea" placeholder="Model purpose and capabilities..."></textarea>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" class="dc-btn-secondary" data-modal-close>Cancel</button>
                        <button type="submit" class="dc-btn-primary">Save Model</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Edit Modals -->
        @foreach ($models as $m)
            <div id="editModelModal-{{ $m->id }}" class="dc-modal-backdrop" hidden>
                <div class="dc-modal-panel p-6">
                    <div class="flex items-center justify-between mb-5">
                        <h2 class="text-lg font-bold text-[var(--text-primary)]">Edit {{ $m->slug }}</h2>
                        <button type="button" class="dc-btn-secondary !py-1 !px-2.5 !text-xs" data-modal-close>Close</button>
                    </div>
                    <form method="POST" action="{{ route('dashboard.models.update', $m) }}" class="space-y-4">
                        @csrf
                        @method('PUT')
                        <div class="grid sm:grid-cols-2 gap-3">
                            <div>
                                <label class="dc-label">Display name</label>
                                <input name="name" type="text" value="{{ $m->name }}" class="dc-input" required>
                            </div>
                            <div>
                                <label class="dc-label">Model slug</label>
                                <input name="slug" type="text" value="{{ $m->slug }}" class="dc-input font-mono" required>
                            </div>
                        </div>
                        <div class="grid sm:grid-cols-3 gap-3">
                            <div>
                                <label class="dc-label">Version</label>
                                <input name="version" type="text" value="{{ $m->version }}" class="dc-input font-mono" required>
                            </div>
                            <div>
                                <label class="dc-label">Category</label>
                                <select name="category" class="dc-select" required>
                                    @foreach (['llm' => 'LLM', 'code' => 'Code', 'vision' => 'Vision', 'embed' => 'Embeddings'] as $k => $lbl)
                                        <option value="{{ $k }}" @selected($m->category === $k)>{{ $lbl }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="dc-label">Status</label>
                                <select name="status" class="dc-select" required>
                                    @foreach (['active' => 'Active', 'staging' => 'Staging', 'deprecated' => 'Deprecated'] as $k => $lbl)
                                        <option value="{{ $k }}" @selected($m->status === $k)>{{ $lbl }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="grid sm:grid-cols-2 gap-3">
                            <div>
                                <label class="dc-label">Owner / Team</label>
                                <input name="owner" type="text" value="{{ $m->owner }}" class="dc-input" required>
                            </div>
                            <div>
                                <label class="dc-label">Context window</label>
                                <input name="context_window" type="number" value="{{ $m->context_window }}" min="512" class="dc-input font-mono" required>
                            </div>
                        </div>
                        <div>
                            <label class="dc-label">Serving runtime</label>
                            <input name="proposed_runtime" type="text" value="{{ $m->proposed_runtime }}" class="dc-input">
                        </div>
                        <div>
                            <label class="dc-label">Description</label>
                            <textarea name="description" rows="3" class="dc-textarea">{{ $m->description }}</textarea>
                        </div>
                        <div class="flex justify-end gap-2 pt-2">
                            <button type="button" class="dc-btn-secondary" data-modal-close>Cancel</button>
                            <button type="submit" class="dc-btn-primary">Update Model</button>
                        </div>
                    </form>
                </div>
            </div>
        @endforeach
    @endif
@endsection
