@extends('layouts.landing')

@section('title', 'NVIDIA Technology Architecture — MarbleSequence')
@section('description', 'Explore MarbleSequence’s five-layer NVIDIA technology architecture: NVIDIA Dynamo, NIM, Triton, TensorRT-LLM, and CUDA.')

@section('content')
    <section class="relative overflow-hidden border-b border-line pt-16 pb-16 lg:pt-24 lg:pb-20">
        <div class="pointer-events-none absolute inset-0 grid-bg mask-fade-radial" aria-hidden="true"></div>
        <div class="container-oz relative">
            <h1 class="h-display max-w-4xl text-text">
                NVIDIA technology architecture
            </h1>
            <p class="lead max-w-2xl">
                MarbleSequence unifies control-plane governance, endpoint routing, API key lifecycle, and request telemetry over a five-layer NVIDIA accelerated inference stack.
            </p>
        </div>
    </section>

    <section class="section">
        <div class="container-oz grid gap-5">
            @foreach ($nvidiaStack as $item)
                <article class="card card-pad grid gap-6 lg:grid-cols-[0.45fr_1fr]" data-reveal>
                    <div class="flex flex-col justify-between border-b border-line pb-4 lg:border-r lg:border-b-0 lg:pr-6 lg:pb-0">
                        <div>
                            <span class="mono-label text-accent-ink">{{ $item['layer'] }}</span>
                            <h2 class="mt-2 text-2xl font-semibold text-text">{{ $item['name'] }}</h2>
                            <p class="mt-1 text-[0.88rem] text-muted">{{ $item['role'] }}</p>
                        </div>
                        <span class="badge badge-ok mt-4 w-fit">{{ $item['badge'] }} layer</span>
                    </div>
                    <div class="flex flex-col justify-center">
                        <p class="text-[0.95rem] leading-relaxed text-muted">{{ $item['summary'] }}</p>
                        <div class="mt-5 inline-flex w-fit items-center gap-2 rounded-lg border border-line bg-bg-raised px-3.5 py-2 font-mono text-[0.78rem] text-text">
                            <x-icon name="cpu" class="h-4 w-4 text-accent-ink"/>
                            <span>Architectural focus: {{ $item['focus'] }}</span>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <section class="section divider-x bg-bg-raised">
        <div class="container-oz">
            <div class="card card-pad grid items-center gap-6 lg:grid-cols-[1.3fr_0.7fr]">
                <div>
                    <h2 class="text-2xl font-semibold text-text">Unified Control Plane &amp; Accelerated Serving</h2>
                    <p class="mt-2 text-[0.92rem] leading-relaxed text-muted">
                        MarbleSequence connects enterprise governance, RBAC permissions, versioned configurations, and SQL usage auditing directly with NVIDIA Dynamo, NIM, Triton, TensorRT-LLM, and CUDA.
                    </p>
                </div>
                <div class="flex flex-wrap gap-3 lg:justify-end">
                    <a href="{{ route('contact', ['plan' => 'enterprise']) }}" class="btn btn-primary">Discuss Architecture</a>
                    <a href="{{ route('platform') }}" class="btn btn-secondary">View Platform</a>
                </div>
            </div>
        </div>
    </section>
@endsection
