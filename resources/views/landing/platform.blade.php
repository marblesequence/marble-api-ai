@extends('layouts.landing')

@section('title', 'Platform Architecture | MarbleSequence')
@section('description', 'Explore MarbleSequence’s six intelligent AI control-plane modules, architecture, and enterprise governance pillars.')

@section('content')
    <section class="relative overflow-hidden border-b border-line pt-16 pb-16 lg:pt-24 lg:pb-20">
        <div class="pointer-events-none absolute inset-0 grid-bg mask-fade-radial" aria-hidden="true"></div>
        <div class="container-oz relative">
            <h1 class="h-display max-w-4xl text-text">
                Platform modules and architecture
            </h1>
            <p class="lead max-w-2xl">
                Designed as an intelligent AI API control plane, MarbleSequence organizes AI models, API endpoints, credential records, request logs, configurations, and smart usage reporting.
            </p>
        </div>
    </section>

    <section class="section">
        <div class="container-oz grid gap-6">
            @foreach ($modules as $mod)
                <article id="module-{{ $mod['key'] }}" class="card card-pad scroll-mt-24 grid gap-6 lg:grid-cols-[1.1fr_1fr]" data-reveal>
                    <div>
                        <div class="flex items-center gap-3.5">
                            <span class="grid h-16 w-16 flex-none place-items-center rounded-2xl border border-line bg-[#0e1216] p-2.5">
                                <img src="{{ asset($mod['image']) }}" alt="{{ $mod['name'] }}" class="h-full w-full object-contain" loading="lazy">
                            </span>
                            <span class="mono-label text-accent-ink">Module {{ $mod['index'] }}</span>
                        </div>
                        <h2 class="mt-4 text-2xl font-semibold tracking-tight text-text">{{ $mod['name'] }}</h2>
                        <p class="mt-2.5 text-[0.95rem] leading-relaxed text-muted">{{ $mod['description'] }}</p>
                        <div class="mt-5 rounded-xl border border-line bg-bg-raised p-4">
                            <p class="mono-label text-[0.65rem]">Business Challenge Addressed</p>
                            <p class="mt-1 text-[0.88rem] text-text">{{ $mod['challenge'] }} → <span class="text-muted">{{ $mod['outcome'] }}</span></p>
                        </div>
                    </div>
                    <div class="flex flex-col justify-center rounded-xl border border-line bg-bg-raised p-5">
                        <p class="mono-label mb-3">Key Capabilities</p>
                        <ul class="grid gap-3 text-[0.9rem] text-muted">
                            @foreach ($mod['highlights'] as $item)
                                <li class="flex items-start gap-2.5">
                                    <x-icon name="check" class="mt-0.5 h-4 w-4 flex-none text-accent-ink"/>
                                    <span>{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <section class="section divider-x bg-bg-raised">
        <div class="container-oz grid gap-6 lg:grid-cols-2">
            <div class="card card-pad" data-reveal>
                <h2 class="text-2xl font-semibold text-text">Intelligent Control-Plane Architecture</h2>
                <ul class="mt-5 grid gap-3 text-[0.9rem] text-muted">
                    <li class="flex items-start gap-2.5"><x-icon name="database" class="mt-0.5 h-4 w-4 flex-none text-accent-ink"/><span>Structured, high-integrity data store with full model-to-endpoint relationship mapping and audit trails.</span></li>
                    <li class="flex items-start gap-2.5"><x-icon name="shield" class="mt-0.5 h-4 w-4 flex-none text-accent-ink"/><span>Role-based access across Administrator, ML Engineer, Developer, and Viewer roles.</span></li>
                    <li class="flex items-start gap-2.5"><x-icon name="sliders" class="mt-0.5 h-4 w-4 flex-none text-accent-ink"/><span>Server-side API configuration validation and chronological activity history.</span></li>
                    <li class="flex items-start gap-2.5"><x-icon name="bar-chart" class="mt-0.5 h-4 w-4 flex-none text-accent-ink"/><span>Responsive UI optimized for desktop, tablet, and mobile engineering teams.</span></li>
                </ul>
            </div>

            <div class="card card-pad" data-reveal>
                <h2 class="text-2xl font-semibold text-text">Enterprise Security &amp; Governance</h2>
                <p class="mt-2 text-[0.9rem] text-muted">Built-in controls protect every API endpoint, credential record, and administrative workflow:</p>
                <ul class="mt-5 grid gap-2.5 text-[0.88rem] text-muted">
                    @foreach ($securityStandards as $item)
                        <li class="flex items-start gap-2.5 rounded-lg border border-line bg-bg-raised px-3.5 py-2.5">
                            <x-icon name="shield" class="mt-0.5 h-4 w-4 flex-none text-accent-ink"/>
                            <span>{{ $item }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container-oz">
            <div class="grid gap-6 lg:grid-cols-2">
                <div class="card card-pad" data-reveal>
                    <p class="mono-label">Target Markets</p>
                    <div class="mt-4 flex flex-wrap gap-2">
                        @foreach ($targetMarkets as $market)
                            <span class="badge">{{ $market }}</span>
                        @endforeach
                    </div>
                </div>
                <div class="card card-pad" data-reveal>
                    <p class="mono-label">Primary Users</p>
                    <div class="mt-4 flex flex-wrap gap-2">
                        @foreach ($personas as $persona)
                            <span class="badge badge-accent">{{ $persona }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
