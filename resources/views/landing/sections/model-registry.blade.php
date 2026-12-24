<section id="models" class="section" aria-labelledby="models-title">
    <div class="container-oz">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
            <div class="section-head" data-reveal>
                <h2 id="models-title" class="h-section text-text">
                    Model registry
                </h2>
                <p class="lead">
                    Active model catalog tracked with semantic versions, bound API endpoints, engineering ownership, and NVIDIA serving runtimes.
                </p>
            </div>

            <div class="no-scrollbar -mx-5 flex gap-2 overflow-x-auto px-5 lg:mx-0 lg:px-0" role="group" aria-label="Filter models by category" data-filter-group="models" data-reveal>
                <button type="button" class="chip-btn flex-none" data-filter="all" aria-pressed="true">All</button>
                <button type="button" class="chip-btn flex-none" data-filter="llm" aria-pressed="false">LLM</button>
                <button type="button" class="chip-btn flex-none" data-filter="code" aria-pressed="false">Code</button>
                <button type="button" class="chip-btn flex-none" data-filter="vision" aria-pressed="false">Vision</button>
                <button type="button" class="chip-btn flex-none" data-filter="embed" aria-pressed="false">Embeddings</button>
            </div>
        </div>

        <div class="card mt-10 overflow-x-auto p-0" data-reveal>
            <table class="data-table w-full min-w-[54rem]" data-sort-table>
                <caption class="sr-only">
                    Active model registry catalog. <span data-filter-count="models">{{ count($modelsCatalog) }}</span> models shown.
                </caption>
                <thead>
                    <tr>
                        <th scope="col" data-sort-key="slug" data-sort-type="text" aria-sort="none">
                            <button type="button">Model <x-icon name="sort" class="h-3.5 w-3.5 opacity-60"/></button>
                        </th>
                        <th scope="col" data-sort-key="version" data-sort-type="text" aria-sort="none">
                            <button type="button">Version <x-icon name="sort" class="h-3.5 w-3.5 opacity-60"/></button>
                        </th>
                        <th scope="col">Owner</th>
                        <th scope="col">Endpoint</th>
                        <th scope="col" data-sort-key="context" data-sort-type="number" aria-sort="none">
                            <button type="button">Context <x-icon name="sort" class="h-3.5 w-3.5 opacity-60"/></button>
                        </th>
                        <th scope="col" data-sort-key="latency" data-sort-type="number" aria-sort="none">
                            <button type="button">Target Latency <x-icon name="sort" class="h-3.5 w-3.5 opacity-60"/></button>
                        </th>
                        <th scope="col" data-sort-key="requests" data-sort-type="number" aria-sort="none">
                            <button type="button">24h Records <x-icon name="sort" class="h-3.5 w-3.5 opacity-60"/></button>
                        </th>
                        <th scope="col">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($modelsCatalog as $model)
                        <tr data-category="{{ $model['category'] }}"
                            data-sort-slug="{{ $model['slug'] }}"
                            data-sort-version="{{ $model['version'] }}"
                            data-sort-context="{{ $model['context_num'] }}"
                            data-sort-latency="{{ $model['latency_ms'] }}"
                            data-sort-requests="{{ $model['requests_24h'] }}">
                            <th scope="row" class="text-text">
                                <span class="block font-medium">{{ $model['display'] }}</span>
                                <span class="mt-0.5 block font-mono text-[0.72rem] font-normal text-faint">{{ $model['slug'] }}</span>
                            </th>
                            <td><span class="badge font-mono text-[0.7rem]">{{ $model['version'] }}</span></td>
                            <td class="font-sans text-[0.83rem] text-muted">{{ $model['owner'] }}</td>
                            <td class="text-accent-ink">{{ $model['endpoint'] }}</td>
                            <td>{{ $model['context'] }}</td>
                            <td>{{ $model['latency_ms'] }} ms</td>
                            <td>{{ number_format($model['requests_24h']) }}</td>
                            <td>
                                @if ($model['status'] === 'Active')
                                    <span class="badge badge-ok">Active</span>
                                @else
                                    <span class="badge badge-warn">Staging</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <p class="mt-3 text-right font-mono text-[0.72rem] text-faint">
            Showing <span data-filter-count="models">{{ count($modelsCatalog) }}</span> registered models.
        </p>
    </div>
</section>
