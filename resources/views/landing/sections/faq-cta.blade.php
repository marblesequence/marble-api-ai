<section id="faq" class="section divider-x bg-bg-raised" aria-labelledby="faq-title">
    <div class="container-oz">
        <div class="grid gap-10 lg:grid-cols-[0.85fr_1.15fr]">
            <div data-reveal>
                <h2 id="faq-title" class="h-section text-text">
                    Everything You Need to Know
                </h2>
                <p class="lead">
                    Find answers to common questions about MarbleSequence, its features, AI model connections, API management, and available plans.
                </p>
                <a href="{{ route('contact') }}" class="btn btn-secondary mt-7">
                    Ask our engineering team
                    <x-icon name="arrow-right" class="icon icon-shift"/>
                </a>
            </div>

            <div class="grid gap-3" data-reveal>
                @foreach ($faqs as $idx => $faq)
                    <details class="accordion-item card overflow-hidden" {{ $idx === 0 ? 'open' : '' }}>
                        <summary class="flex items-center justify-between gap-4 px-6 py-4.5 text-[0.96rem] font-medium text-text hover:bg-surface-2 transition-colors">
                            <span>{{ $faq['q'] }}</span>
                            <x-icon name="chevron-down" class="accordion-chevron h-4 w-4 flex-none text-muted"/>
                        </summary>
                        <div class="border-t border-line px-6 py-4 text-[0.9rem] leading-relaxed text-muted">
                            {{ $faq['a'] }}
                        </div>
                    </details>
                @endforeach
            </div>
        </div>
    </div>
</section>

<!-- Final CTA card -->
<section id="cta" class="section" aria-labelledby="cta-title">
    <div class="container-oz">
        <div class="card overflow-hidden p-7 sm:p-10 lg:p-12" data-reveal>
            <div class="grid items-center gap-8 lg:grid-cols-[1.2fr_1fr]">
                <div>
                    <h2 id="cta-title" class="h-section text-text">
                        Bring Your AI Services Together
                    </h2>
                    <p class="lead">
                        Manage your AI models, API connections, and service activity from one central platform. Discover how MarbleSequence can help your team keep its AI services organised.
                    </p>
                    <div class="mt-7 flex flex-wrap gap-3">
                        <a href="{{ route('contact') }}" class="btn btn-primary btn-lg">
                            Contact Enterprise
                            <x-icon name="arrow-right" class="icon icon-shift"/>
                        </a>
                        <a href="{{ route('product') }}" class="btn btn-secondary btn-lg">Explore Marble X.1</a>
                    </div>
                </div>

                <div class="rounded-2xl border border-line bg-bg-raised p-6">
                    <p class="mono-label mb-4">Onboarding Flow</p>
                    <ol class="grid gap-3 text-[0.88rem] text-muted">
                        <li class="flex items-start gap-3">
                            <span class="grid h-6 w-6 flex-none place-items-center rounded-md border border-line bg-surface font-mono text-[0.72rem] text-accent-ink">1</span>
                            <span>Create your workspace and assign RBAC roles to team members.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="grid h-6 w-6 flex-none place-items-center rounded-md border border-line bg-surface font-mono text-[0.72rem] text-accent-ink">2</span>
                            <span>Register externally hosted AI model endpoints and parameters.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="grid h-6 w-6 flex-none place-items-center rounded-md border border-line bg-surface font-mono text-[0.72rem] text-accent-ink">3</span>
                            <span>Provision SHA-256 hashed API key records with named owners.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="grid h-6 w-6 flex-none place-items-center rounded-md border border-line bg-surface font-mono text-[0.72rem] text-accent-ink">4</span>
                            <span>Review request logs, audit trails, and intelligent usage summaries.</span>
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</section>
