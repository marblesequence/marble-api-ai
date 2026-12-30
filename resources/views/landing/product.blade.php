@extends('layouts.landing')

@section('title', 'Marble X.1 | AI Model API Management Dashboard | MarbleSequence')
@section('description', 'Marble X.1 is a centralized AI Model API management dashboard for registering, configuring, securing, and auditing externally hosted AI model endpoints, with a planned NVIDIA serving integration roadmap.')

@section('content')
    <section class="relative overflow-hidden border-b border-line pt-16 pb-16 lg:pt-24 lg:pb-20">
        <div class="pointer-events-none absolute inset-0 grid-bg mask-fade-radial" aria-hidden="true"></div>
        <div class="container-oz relative">
            <h1 class="h-display max-w-4xl text-text">
                Marble X.1
            </h1>
            <p class="lead max-w-3xl">
                Marble X.1 is MarbleSequence's centralized AI Model API management dashboard for registering, configuring, securing, and auditing externally hosted or third-party AI model endpoints. MarbleSequence does not host or execute the underlying AI models.
            </p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('login') }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-lg">
                    Launch Marble X.1 Console
                    <x-icon name="arrow-right" class="icon icon-shift"/>
                </a>
                <a href="{{ route('pricing') }}" class="btn btn-secondary btn-lg">View Pricing</a>
            </div>
        </div>
    </section>

    <!-- Six Core Marble X.1 Modules -->
    <section class="section" aria-labelledby="marble-x1-modules-title">
        <div class="container-oz">
            <div class="section-head mb-12" data-reveal>
                <h2 id="marble-x1-modules-title" class="h-section text-text">
                    Inside Marble X.1: six core capabilities
                </h2>
                <p class="lead">
                    Engineered as an intelligent AI operations control plane, Marble X.1 keeps AI models, API connections, access details, configurations, request logs, and analytics organised in one platform.
                </p>
            </div>

            <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($modules as $mod)
                    <article class="card card-pad flex flex-col justify-between transition-colors hover:border-line-strong" data-reveal>
                        <div>
                            <div class="flex items-center gap-3.5">
                                <span class="grid h-14 w-14 flex-none place-items-center rounded-xl border border-line bg-[#0e1216] p-2">
                                    <img src="{{ asset($mod['image']) }}" alt="{{ $mod['name'] }}" class="h-full w-full object-contain" loading="lazy">
                                </span>
                                <span class="mono-label text-accent-ink">Module {{ $mod['index'] }}</span>
                            </div>
                            <h3 class="mt-5 text-lg font-semibold text-text">{{ $mod['name'] }}</h3>
                            <p class="mt-2 text-[0.9rem] leading-relaxed text-muted">{{ $mod['description'] }}</p>
                        </div>
                        <ul class="mt-5 grid gap-2 border-t border-line pt-4 text-[0.82rem] text-muted">
                            @foreach (array_slice($mod['highlights'], 0, 3) as $item)
                                <li class="flex items-start gap-2">
                                    <x-icon name="check" class="mt-0.5 h-3.5 w-3.5 flex-none text-accent-ink"/>
                                    <span>{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Planned NVIDIA Technology Integration Roadmap (Exclusive to Marble X.1 Page) -->
    <section id="nvidia-stack" class="section divider-x bg-bg-raised" aria-labelledby="marble-x1-nvidia-title">
        <div class="container-oz">
            <div class="section-head mb-12" data-reveal>
                <span class="badge badge-warn mb-4 w-fit">Planned Infrastructure Roadmap</span>
                <h2 id="marble-x1-nvidia-title" class="h-section text-text">
                    Planned NVIDIA Technology Integration
                </h2>
                <p class="lead">
                    Today, Marble X.1 operates as a centralized AI management control plane for governing external model APIs. On our infrastructure roadmap, we plan to integrate five NVIDIA serving layers (Dynamo, NIM, Triton, TensorRT-LLM, and CUDA) to enable future accelerated GPU inference orchestration behind Marble X.1 endpoints.
                </p>
            </div>

            <!-- Five-layer planned schematic -->
            <div class="card mb-8 p-5 sm:p-7 overflow-x-auto" data-reveal>
                <svg viewBox="0 0 1060 220" class="w-full min-w-[780px] h-auto" role="img" aria-label="Marble X.1 control plane to planned NVIDIA five-layer serving roadmap schematic">
                    <defs>
                        <marker id="arrowAccentMarbleX1" viewBox="0 0 10 10" refX="8" refY="5" markerWidth="6" markerHeight="6" orient="auto-start-reverse">
                            <path d="M 0 1 L 10 5 L 0 9 z" fill="var(--accent-ink)"/>
                        </marker>
                    </defs>

                    <rect x="16" y="42" width="180" height="136" rx="14" fill="var(--surface-2)" stroke="var(--line-strong)" stroke-width="1.5"/>
                    <text x="106" y="76" text-anchor="middle" font-family="var(--font-mono)" font-size="10" fill="var(--accent-ink)">APPLICATION</text>
                    <text x="106" y="106" text-anchor="middle" font-size="15" font-weight="600" fill="var(--text)">Developer &amp;</text>
                    <text x="106" y="126" text-anchor="middle" font-size="15" font-weight="600" fill="var(--text)">Enterprise Clients</text>
                    <text x="106" y="152" text-anchor="middle" font-family="var(--font-mono)" font-size="10" fill="var(--faint)">REST / API Keys</text>

                    <line x1="196" y1="110" x2="226" y2="110" stroke="var(--accent-ink)" stroke-width="2" marker-end="url(#arrowAccentMarbleX1)"/>

                    <rect x="232" y="28" width="150" height="164" rx="14" fill="var(--bg-raised)" stroke="var(--accent-ink)" stroke-width="1.8"/>
                    <text x="307" y="64" text-anchor="middle" font-family="var(--font-mono)" font-size="10" fill="var(--accent-ink)">LIVE TODAY</text>
                    <text x="307" y="96" text-anchor="middle" font-size="14" font-weight="600" fill="var(--text)">Marble X.1</text>
                    <text x="307" y="122" text-anchor="middle" font-family="var(--font-mono)" font-size="9.5" fill="var(--muted)">AI Control Plane</text>
                    <text x="307" y="140" text-anchor="middle" font-family="var(--font-mono)" font-size="9.5" fill="var(--muted)">RBAC &amp; Audit Logs</text>
                    <text x="307" y="158" text-anchor="middle" font-family="var(--font-mono)" font-size="9.5" fill="var(--muted)">API Key Governance</text>

                    <line x1="382" y1="110" x2="412" y2="110" stroke="var(--accent-ink)" stroke-width="2" stroke-dasharray="5 4" marker-end="url(#arrowAccentMarbleX1)"/>

                    <text x="420" y="37" font-family="var(--font-mono)" font-size="10" fill="var(--faint)">PLANNED NVIDIA SERVING ROADMAP</text>

                    @php
                        $layers = [
                            ['L5', 'NVIDIA Dynamo', 'Orchestration', 420],
                            ['L4', 'NVIDIA NIM', 'Microservices', 546],
                            ['L3', 'NVIDIA Triton', 'Serving', 672],
                            ['L2', 'TensorRT-LLM', 'Acceleration', 798],
                            ['L1', 'NVIDIA CUDA', 'GPU Compute', 924],
                        ];
                    @endphp
                    @foreach ($layers as $i => [$lvl, $name, $role, $x])
                        <rect x="{{ $x }}" y="48" width="114" height="124" rx="12" fill="var(--surface-2)" stroke="var(--line)" stroke-width="1.4" stroke-dasharray="4 3"/>
                        <text x="{{ $x + 57 }}" y="76" text-anchor="middle" font-family="var(--font-mono)" font-size="10" font-weight="600" fill="var(--accent-ink)">{{ $lvl }}</text>
                        <text x="{{ $x + 57 }}" y="110" text-anchor="middle" font-size="12" font-weight="600" fill="var(--text)">{{ $name }}</text>
                        <text x="{{ $x + 57 }}" y="132" text-anchor="middle" font-family="var(--font-mono)" font-size="9.5" fill="var(--muted)">{{ $role }}</text>
                        @if ($i < 4)
                            <line x1="{{ $x + 114 }}" y1="110" x2="{{ $x + 126 }}" y2="110" stroke="var(--line-strong)" stroke-width="1.8" stroke-dasharray="3 2" marker-end="url(#arrowAccentMarbleX1)"/>
                        @endif
                    @endforeach
                </svg>
            </div>

            <div class="grid gap-5">
                @foreach ($nvidiaStack as $item)
                    <article class="card card-pad grid gap-6 lg:grid-cols-[0.45fr_1fr]" data-reveal>
                        <div class="flex flex-col justify-between border-b border-line pb-4 lg:border-r lg:border-b-0 lg:pr-6 lg:pb-0">
                            <div>
                                <span class="mono-label text-accent-ink">{{ $item['layer'] }}</span>
                                <h3 class="mt-2 text-2xl font-semibold text-text">{{ $item['name'] }}</h3>
                                <p class="mt-1 text-[0.88rem] text-muted">{{ $item['role'] }}</p>
                            </div>
                            <span class="badge badge-warn mt-4 w-fit">{{ $item['badge'] }}</span>
                        </div>
                        <div class="flex flex-col justify-center">
                            <p class="text-[0.95rem] leading-relaxed text-muted">{{ $item['summary'] }}</p>
                            <div class="mt-5 inline-flex w-fit items-center gap-2 rounded-lg border border-line bg-surface px-3.5 py-2 font-mono text-[0.78rem] text-text">
                                <x-icon name="cpu" class="h-4 w-4 text-accent-ink"/>
                                <span>Target capability: {{ $item['focus'] }}</span>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <!-- RBAC & Governance Summary -->
    <section class="section" aria-labelledby="marble-x1-rbac-title">
        <div class="container-oz">
            <div class="card overflow-hidden p-0" data-reveal>
                <div class="p-6 pb-4">
                    <h2 id="marble-x1-rbac-title" class="text-2xl font-semibold text-text">Marble X.1 Access Control &amp; Governance</h2>
                    <p class="mt-1.5 text-[0.9rem] text-muted">Four granular permission tiers isolate administration, model engineering, API key ownership, and audit visibility.</p>
                </div>
                <div class="overflow-x-auto border-t border-line">
                    <table class="data-table w-full min-w-[44rem]">
                        <thead>
                            <tr>
                                <th>Role</th>
                                <th>Description</th>
                                <th>Registry</th>
                                <th>Endpoints</th>
                                <th>API Keys</th>
                                <th>Configs</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($rbacRoles as $role)
                                <tr>
                                    <th scope="row" class="text-text font-medium">{{ $role['role'] }}</th>
                                    <td class="font-sans whitespace-normal max-w-xs text-[0.82rem]">{{ $role['description'] }}</td>
                                    <td>{{ $role['permissions']['registry'] }}</td>
                                    <td>{{ $role['permissions']['endpoints'] }}</td>
                                    <td>{{ $role['permissions']['keys'] }}</td>
                                    <td>{{ $role['permissions']['configs'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-8 card card-pad grid items-center gap-6 lg:grid-cols-[1.3fr_0.7fr]" data-reveal>
                <div>
                    <h2 class="text-2xl font-semibold text-text">Ready to deploy Marble X.1?</h2>
                    <p class="mt-2 text-[0.92rem] leading-relaxed text-muted">
                        Open the Marble X.1 management console in a separate tab, explore Stripe pricing plans, or schedule an onboarding call with our San Francisco or Kandy engineering teams.
                    </p>
                </div>
                <div class="flex flex-wrap gap-3 lg:justify-end">
                    <a href="{{ route('login') }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary">Open Marble X.1 Console</a>
                    <a href="{{ route('contact', ['plan' => 'enterprise']) }}" class="btn btn-secondary">Contact Sales</a>
                </div>
            </div>
        </div>
    </section>
@endsection
