<section id="nvidia" class="section divider-x bg-bg-raised" aria-labelledby="nvidia-title">
    <div class="container-oz">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
            <div class="section-head" data-reveal>
                <h2 id="nvidia-title" class="h-section text-text">
                    NVIDIA technology architecture
                </h2>
                <p class="lead">
                    MarbleSequence unifies model registries, endpoint routing, API keys, and request telemetry over a five-layer NVIDIA accelerated inference stack.
                </p>
            </div>
            <a href="{{ route('nvidia') }}" class="btn btn-secondary self-start lg:self-end" data-reveal>
                Explore architecture
                <x-icon name="arrow-right" class="icon icon-shift"/>
            </a>
        </div>

        <!-- Crisp Architectural Pipeline Schematic SVG -->
        <div class="card mt-10 p-5 sm:p-7 overflow-x-auto" data-reveal>
            <svg viewBox="0 0 1060 220" class="w-full min-w-[780px] h-auto" role="img" aria-label="MarbleSequence control plane to NVIDIA five-layer inference stack schematic">
                <!-- Connecting pipeline line -->
                <line x1="150" y1="110" x2="910" y2="110" stroke="var(--line-strong)" stroke-width="2" stroke-dasharray="5 5"/>

                <!-- Node 1: Client APIs -->
                <rect x="10" y="64" width="142" height="92" rx="12" fill="var(--bg-raised)" stroke="var(--line-strong)" stroke-width="1.5"/>
                <text x="81" y="96" text-anchor="middle" font-family="var(--font-mono)" font-size="10" fill="var(--faint)">INGRESS</text>
                <text x="81" y="118" text-anchor="middle" font-size="13.5" font-weight="600" fill="var(--text)">Client SDKs</text>
                <text x="81" y="136" text-anchor="middle" font-family="var(--font-mono)" font-size="10" fill="var(--muted)">REST / cURL / PHP</text>

                <!-- Arrow 1->2 -->
                <polygon points="170,110 161,105 161,115" fill="var(--accent-ink)"/>

                <!-- Node 2: MarbleSequence Control Plane -->
                <rect x="176" y="42" width="194" height="136" rx="14" fill="var(--surface-2)" stroke="var(--accent-ink)" stroke-width="1.8"/>
                <text x="273" y="72" text-anchor="middle" font-family="var(--font-mono)" font-size="10" fill="var(--accent-ink)">CONTROL PLANE</text>
                <text x="273" y="96" text-anchor="middle" font-size="15" font-weight="700" fill="var(--text)">MarbleSequence</text>
                <text x="273" y="118" text-anchor="middle" font-family="var(--font-mono)" font-size="10" fill="var(--muted)">Registry, Endpoints, Keys</text>
                <text x="273" y="136" text-anchor="middle" font-family="var(--font-mono)" font-size="10" fill="var(--muted)">Configs, Request Audit</text>
                <text x="273" y="158" text-anchor="middle" font-family="var(--font-mono)" font-size="9.5" fill="var(--faint)">Laravel + SQL + RBAC</text>

                <!-- Arrow 2->3 -->
                <polygon points="390,110 381,105 381,115" fill="var(--accent-ink)"/>

                <!-- 5 NVIDIA Layers vertical stack -->
                <rect x="398" y="14" width="650" height="192" rx="14" fill="var(--bg-raised)" stroke="var(--line-strong)" stroke-width="1.2"/>
                <text x="420" y="37" font-family="var(--font-mono)" font-size="10" fill="var(--faint)">NVIDIA ACCELERATED INFERENCE STACK</text>

                @php
                    $svgLayers = [
                        ['L5', 'NVIDIA Dynamo', 'Orchestration', 420],
                        ['L4', 'NVIDIA NIM', 'Microservices', 546],
                        ['L3', 'NVIDIA Triton', 'Serving', 672],
                        ['L2', 'TensorRT-LLM', 'Acceleration', 798],
                        ['L1', 'NVIDIA CUDA', 'GPU Compute', 924],
                    ];
                @endphp
                @foreach ($svgLayers as [$lvl, $title, $sub, $x])
                    <rect x="{{ $x }}" y="56" width="110" height="126" rx="10" fill="var(--surface)" stroke="var(--line-strong)" stroke-width="1.2"/>
                    <rect x="{{ $x }}" y="56" width="110" height="24" rx="10" fill="var(--surface-2)"/>
                    <text x="{{ $x + 55 }}" y="72" text-anchor="middle" font-family="var(--font-mono)" font-size="10" font-weight="600" fill="var(--accent-ink)">{{ $lvl }}</text>
                    <text x="{{ $x + 55 }}" y="114" text-anchor="middle" font-size="12" font-weight="600" fill="var(--text)">{{ $title }}</text>
                    <text x="{{ $x + 55 }}" y="136" text-anchor="middle" font-family="var(--font-mono)" font-size="9.5" fill="var(--muted)">{{ $sub }}</text>
                    <line x1="{{ $x + 18 }}" y1="154" x2="{{ $x + 92 }}" y2="154" stroke="var(--line)" stroke-width="1"/>
                    <text x="{{ $x + 55 }}" y="169" text-anchor="middle" font-family="var(--font-mono)" font-size="9" fill="var(--ok)">Integrated</text>
                    @if ($x < 924)
                        <polygon points="{{ $x + 123 }},119 {{ $x + 115 }},114 {{ $x + 115 }},124" fill="var(--line-strong)"/>
                    @endif
                @endforeach
            </svg>
        </div>

        <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($nvidiaStack as $idx => $item)
                <article class="card card-pad {{ $idx === 0 ? 'lg:col-span-2' : '' }} flex flex-col justify-between" data-reveal>
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="mono-label text-[0.68rem]">{{ $item['layer'] }}</span>
                            <span class="badge badge-ok text-[0.64rem]">{{ $item['badge'] }}</span>
                        </div>
                        <h3 class="mt-3 text-[1.15rem] font-semibold text-text">{{ $item['name'] }}</h3>
                        <p class="mt-0.5 text-[0.84rem] font-medium text-accent-ink">{{ $item['role'] }}</p>
                        <p class="mt-2.5 text-[0.87rem] leading-relaxed text-muted">{{ $item['summary'] }}</p>
                    </div>
                    <p class="mt-4 border-t border-line pt-3 font-mono text-[0.73rem] text-faint">
                        Focus: {{ $item['focus'] }}
                    </p>
                </article>
            @endforeach
        </div>
    </div>
</section>
