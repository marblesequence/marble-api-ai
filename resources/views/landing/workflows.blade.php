@extends('layouts.landing')

@section('title', 'Developer Integration Workflows | MarbleSequence')
@section('description', 'Follow the four-step MarbleSequence developer workflow: register models, configure endpoints, provision API keys, and audit inference request usage.')

@section('content')
    <section class="relative overflow-hidden border-b border-line pt-16 pb-16 lg:pt-24 lg:pb-20">
        <div class="pointer-events-none absolute inset-0 grid-bg mask-fade-radial" aria-hidden="true"></div>
        <div class="container-oz relative">
            <h1 class="h-display max-w-4xl text-text">
                A Simple Way to Manage Your AI Services
            </h1>
            <p class="lead max-w-2xl">
                Follow four simple steps to organise your AI models, connect API services, manage access, and review request activity. Keep your daily work organised with one central platform.
            </p>
        </div>
    </section>

    <section class="section">
        <div class="container-oz grid gap-6">
            @foreach ($workflowSteps as $step)
                <article class="card overflow-hidden grid lg:grid-cols-[0.85fr_1.15fr]" data-reveal>
                    <div class="p-6 lg:p-8">
                        <p class="mono-label text-accent-ink">Step {{ (int) $step['step'] }}</p>
                        <h2 class="mt-4 text-2xl font-semibold text-text">{{ $step['title'] }}</h2>
                        <p class="mt-2.5 text-[0.93rem] leading-relaxed text-muted">{{ $step['summary'] }}</p>
                    </div>
                    <div class="border-t border-line bg-bg-raised lg:border-t-0 lg:border-l">
                        <div class="flex items-center justify-between border-b border-line px-4 py-2.5">
                            <span class="mono-label text-[0.68rem]">{{ $step['lang'] }}</span>
                            <button type="button" class="btn btn-ghost btn-sm h-7 gap-1 px-2 text-[0.72rem]" data-copy-target="#wf-page-{{ $step['step'] }}">
                                <x-icon name="copy" class="h-3.5 w-3.5"/>
                                <span data-copy-label>Copy</span>
                            </button>
                        </div>
                        <pre id="wf-page-{{ $step['step'] }}" class="code p-5"><code>{{ $step['code'] }}</code></pre>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
@endsection
