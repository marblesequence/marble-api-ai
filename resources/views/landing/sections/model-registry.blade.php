<section id="models" class="section" aria-labelledby="models-title">
    <div class="container-oz">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
            <div class="section-head" data-reveal>
                <h2 id="models-title" class="h-section text-text">
                    Compatible third-party models
                </h2>
                <p class="lead">
                    Register and govern API endpoints for open-weight and third-party AI models hosted on your own infrastructure or external providers.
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
                    Compatible third-party AI model catalog. <span data-filter-count="models">{{ count($modelsCatalog) }}</span> models shown.
                </caption>
                <thead>
                    <tr>
                        <th scope="col" data-sort-key="slug" data-sort-type="text" aria-sort="none">
                            <button type="button">Model <x-icon name="sort" class="h-3.5 w-3.5 opacity-60"/></button>
                        </th>
                        <th scope="col" data-sort-key="provider" data-sort-type="text" aria-sort="none">
                            <button type="button">Provider <x-icon name="sort" class="h-3.5 w-3.5 opacity-60"/></button>
                        </th>
                        <th scope="col">License</th>
                        <th scope="col">Endpoint Pattern</th>
                        <th scope="col" data-sort-key="context" data-sort-type="number" aria-sort="none">
                            <button type="button">Context <x-icon name="sort" class="h-3.5 w-3.5 opacity-60"/></button>
                        </th>
                        <th scope="col">Integration</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($modelsCatalog as $model)
                        <tr data-category="{{ $model['category'] }}"
                            data-sort-slug="{{ $model['slug'] }}"
                            data-sort-provider="{{ $model['provider'] }}"
                            data-sort-context="{{ $model['context_num'] }}">
                            <th scope="row" class="text-text">
                                <span class="block font-medium">{{ $model['display'] }}</span>
                                <span class="mt-0.5 block font-mono text-[0.72rem] font-normal text-faint">{{ $model['slug'] }}</span>
                            </th>
                            <td class="font-sans text-[0.86rem] font-medium text-text">{{ $model['provider'] }}</td>
                            <td class="font-sans text-[0.82rem] text-muted">{{ $model['license'] }}</td>
                            <td class="text-accent-ink">{{ $model['endpoint'] }}</td>
                            <td>{{ $model['context'] }}</td>
                            <td><span class="badge badge-ok">{{ $model['status'] }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between rounded-xl border border-line bg-bg-raised px-4 py-3.5 text-[0.78rem] leading-relaxed text-muted">
            <p>
                <strong class="font-semibold text-text">Built with Llama.</strong>
                Listed models are third-party AI models hosted externally by your infrastructure or chosen API providers. Llama is a trademark of Meta Platforms, Inc. (Llama Community License). Codestral (Mistral AI), DeepSeek, Qwen (Alibaba Cloud), and BGE-M3 (BAAI) belong to their respective owners. MarbleSequence manages API configurations, access keys, and request metadata only.
            </p>
            <p class="font-mono text-[0.72rem] text-faint shrink-0">
                Showing <span data-filter-count="models">{{ count($modelsCatalog) }}</span> models
            </p>
        </div>
    </div>
</section>
