<section id="faq" class="section divider-x bg-bg-raised" aria-labelledby="faq-title">
    <div class="container-oz">
        <div class="grid gap-10 lg:grid-cols-[0.85fr_1.15fr]">
            <div data-reveal>
                <h2 id="faq-title" class="h-section text-text">
                    Frequently asked questions
                </h2>
                <p class="lead">
                    Technical details on MarbleSequence's Laravel &amp; SQL architecture, NVIDIA inference serving stack, and enterprise onboarding.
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

<!-- Final CTA card (Ozmio LLM API pattern) -->
<section id="cta" class="section" aria-labelledby="cta-title">
    <div class="container-oz">
        <div class="card overflow-hidden p-7 sm:p-10 lg:p-12" data-reveal>
            <div class="grid items-center gap-8 lg:grid-cols-[1.2fr_1fr]">
                <div>
                    <h2 id="cta-title" class="h-section text-text">
                        Ready to organize your model endpoints?
                    </h2>
                    <p class="lead">
                        Connect with Marble Sequence Technologies in San Francisco or Kandy to plan your deployment, evaluate the control-plane architecture, or schedule a walkthrough.
                    </p>
                    <div class="mt-7 flex flex-wrap gap-3">
                        <a href="{{ route('contact') }}" class="btn btn-primary btn-lg">
                            Contact Enterprise
                            <x-icon name="arrow-right" class="icon icon-shift"/>
                        </a>
                        <a href="{{ route('company') }}" class="btn btn-secondary btn-lg">About the Company</a>
                    </div>
                </div>

                <div class="overflow-hidden rounded-2xl border border-line bg-bg-raised">
                    <div class="flex items-center justify-between border-b border-line px-4 py-2.5">
                        <span class="mono-label text-[0.68rem]">Laravel quickstart</span>
                        <button type="button" class="btn btn-ghost btn-sm h-7 gap-1 px-2 text-[0.72rem]" data-copy-target="#cta-cmd" aria-label="Copy quickstart commands">
                            <x-icon name="copy" class="h-3.5 w-3.5"/>
                            <span data-copy-label>Copy</span>
                        </button>
                    </div>
                    <pre class="code p-5"><code id="cta-cmd"><span class="text-faint">$</span> composer install
<span class="text-faint">$</span> php artisan migrate --seed
<span class="text-faint">$</span> php artisan serve
<span class="text-ok">✓ MarbleSequence ready on http://127.0.0.1:8000</span>
<span class="text-muted">  6 modules, 4 RBAC roles, SQL backed</span></code></pre>
                </div>
            </div>
        </div>
    </div>
</section>
