<section id="workflows" class="section" aria-labelledby="workflows-title">
    <div class="container-oz">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
            <div class="section-head" data-reveal>
                <h2 id="workflows-title" class="h-section text-text">
                    A Simple Way to Manage Your AI Services
                </h2>
                <p class="lead">
                    Follow four simple steps to organise your AI models, connect API services, manage access, and review request activity. Keep your daily work organised with one central platform.
                </p>
            </div>
            <a href="{{ route('workflows') }}" class="btn btn-secondary self-start lg:self-end" data-reveal>
                View full workflows
                <x-icon name="arrow-right" class="icon icon-shift"/>
            </a>
        </div>

        <div class="mt-12 grid gap-4 md:grid-cols-2">
            @foreach ($workflowSteps as $step)
                <article class="card flex flex-col overflow-hidden" data-reveal>
                    <div class="p-6 pb-4">
                        <p class="mono-label text-accent-ink">Step {{ (int) $step['step'] }}</p>
                        <h3 class="mt-3 text-lg font-semibold text-text">{{ $step['title'] }}</h3>
                        <p class="mt-1.5 text-[0.88rem] leading-relaxed text-muted">{{ $step['summary'] }}</p>
                    </div>
                    <div class="mt-auto border-t border-line bg-bg-raised">
                        <div class="flex items-center justify-between border-b border-line px-4 py-2">
                            <span class="mono-label text-[0.66rem]">{{ $step['lang'] }}</span>
                            <button type="button" class="btn btn-ghost btn-sm h-7 gap-1 px-2 text-[0.72rem]" data-copy-target="#wf-code-{{ $step['step'] }}" aria-label="Copy {{ $step['title'] }} example">
                                <x-icon name="copy" class="h-3.5 w-3.5"/>
                                <span data-copy-label>Copy</span>
                            </button>
                        </div>
                        <pre id="wf-code-{{ $step['step'] }}" class="code px-4 py-4"><code>{{ $step['code'] }}</code></pre>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
