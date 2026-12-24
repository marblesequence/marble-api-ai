@extends('layouts.landing')

@section('title', $title.' — MarbleSequence')
@section('description', $subtitle)

@section('content')
    <section class="relative overflow-hidden border-b border-line pt-16 pb-12 lg:pt-20 lg:pb-14">
        <div class="pointer-events-none absolute inset-0 grid-bg mask-fade-radial" aria-hidden="true"></div>
        <div class="container-oz relative">
            <h1 class="h-section text-text">{{ $title }}</h1>
            <p class="lead max-w-2xl">{{ $subtitle }}</p>
            <p class="mt-4 font-mono text-[0.76rem] text-faint">Last updated: {{ now()->format('F j, Y') }}</p>
        </div>
    </section>

    <section class="section">
        <div class="container-oz max-w-3xl">
            <div class="card card-pad grid gap-6 text-[0.93rem] leading-relaxed text-muted">
                @if ($docType === 'privacy')
                    <div>
                        <h2 class="text-lg font-semibold text-text">1. Data Controllers</h2>
                        <p class="mt-2">
                            This Privacy Policy governs information collected through <span class="font-mono text-text">{{ $brand['domain'] }}</span> by
                            <strong class="text-text">{{ $offices['usa']['legal_name'] }}</strong> ({{ $offices['usa']['address'] }}) and
                            <strong class="text-text">{{ $offices['sri_lanka']['legal_name'] }}</strong> ({{ $offices['sri_lanka']['address'] }}).
                        </p>
                    </div>
                    <div>
                        <h2 class="text-lg font-semibold text-text">2. Information We Collect</h2>
                        <p class="mt-2">
                            When you submit an enterprise inquiry or subscribe to monthly updates, we store your contact name, work email address, organization details, selected plan interest, regional office preference, and message inside our SQL database.
                        </p>
                    </div>
                    <div>
                        <h2 class="text-lg font-semibold text-text">3. How We Use Records</h2>
                        <p class="mt-2">
                            Submitted data is used solely to respond to platform inquiries, share product release announcements upon opt-in, and plan enterprise onboarding workflows.
                        </p>
                    </div>
                @else
                    <div>
                        <h2 class="text-lg font-semibold text-text">1. Scope of the Platform</h2>
                        <p class="mt-2">
                            MarbleSequence is an operational AI Model API and Inference Management platform provided by {{ $brand['company'] }}. It delivers centralized model registries, API endpoint management, credential governance, configuration versioning, inference request tracking, and performance analytics.
                        </p>
                    </div>
                    <div>
                        <h2 class="text-lg font-semibold text-text">2. Legal Entities</h2>
                        <p class="mt-2">
                            Services in the Americas are operated by <strong class="text-text">{{ $offices['usa']['legal_name'] }}</strong> ({{ $offices['usa']['phone'] }}). Operations and engineering in Asia-Pacific are supported by <strong class="text-text">{{ $offices['sri_lanka']['legal_name'] }}</strong> ({{ $offices['sri_lanka']['phone'] }}).
                        </p>
                    </div>
                    <div>
                        <h2 class="text-lg font-semibold text-text">3. Acceptable Use</h2>
                        <p class="mt-2">
                            Users agree not to submit unlawful content, bypass security verification checks, or attempt unauthorized access to platform endpoints, credentials, or administrative dashboards.
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
