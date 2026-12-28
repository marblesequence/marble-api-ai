<section id="pricing" class="section" aria-labelledby="pricing-title">
    <div class="container-oz">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
            <div class="section-head" data-reveal>
                <h2 id="pricing-title" class="h-section text-text">
                    Commercial plans
                </h2>
                <p class="lead">
                    API usage-based subscriptions, developer plans, model endpoint management plans, and enterprise inference governance agreements.
                </p>
            </div>

            <div class="inline-flex items-center gap-1 rounded-full border border-line bg-surface p-1 self-start lg:self-end" role="group" aria-label="Billing interval" data-billing-toggle data-reveal>
                <button type="button" class="chip-btn h-8 border-0" data-billing="monthly" aria-pressed="true">Monthly</button>
                <button type="button" class="chip-btn h-8 border-0" data-billing="annual" aria-pressed="false">Annual <span class="font-mono text-[0.68rem] opacity-80">-20%</span></button>
            </div>
        </div>

        <div class="mt-12 grid gap-5 lg:grid-cols-3">
            @foreach ($plans as $plan)
                <article class="card card-pad flex flex-col justify-between {{ $plan['featured'] ? 'border-line-strong bg-surface-2' : '' }}" data-reveal>
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <h3 class="text-lg font-semibold text-text">{{ $plan['name'] }}</h3>
                            <span class="badge {{ $plan['featured'] ? 'badge-accent' : '' }} text-[0.66rem]">{{ $plan['badge'] }}</span>
                        </div>
                        <p class="mt-2 text-[0.87rem] leading-relaxed text-muted">{{ $plan['subtitle'] }}</p>

                        <div class="mt-6 border-y border-line py-5">
                            <p class="stat-num text-text"
                               data-price-monthly="{{ $plan['monthly_price'] }}"
                               data-price-annual="{{ $plan['annual_price'] }}">
                                {{ $plan['monthly_price'] }}
                            </p>
                            <p class="mt-1.5 font-mono text-[0.74rem] text-faint"
                               data-period-monthly="{{ $plan['period'] }}"
                               data-period-annual="{{ $plan['period_annual'] ?? $plan['period'] }}">
                                {{ $plan['period'] }}
                            </p>
                        </div>

                        <ul class="mt-6 grid gap-3 text-[0.87rem] text-muted">
                            @foreach ($plan['features'] as $feature)
                                <li class="flex items-start gap-2.5">
                                    <x-icon name="check" class="mt-0.5 h-4 w-4 flex-none text-accent-ink"/>
                                    <span>{{ $feature }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="mt-8 space-y-2.5">
                        @if ($plan['key'] === 'developer')
                            <a href="{{ route('register') }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="btn btn-secondary w-full">
                                {{ $plan['cta'] }}
                                <x-icon name="arrow-right" class="icon icon-shift"/>
                            </a>
                        @else
                            <a href="{{ route('pricing.checkout', ['plan' => $plan['key'], 'interval' => 'monthly']) }}"
                               data-stripe-plan-link
                               data-href-monthly="{{ route('pricing.checkout', ['plan' => $plan['key'], 'interval' => 'monthly']) }}"
                               data-href-annual="{{ route('pricing.checkout', ['plan' => $plan['key'], 'interval' => 'annual']) }}"
                               class="btn {{ $plan['featured'] ? 'btn-primary' : 'btn-secondary' }} w-full">
                                {{ $plan['cta'] }}
                                <x-icon name="arrow-right" class="icon icon-shift"/>
                            </a>
                            @if ($plan['key'] === 'enterprise')
                                <a href="{{ route('contact', ['plan' => 'enterprise']) }}" class="block text-center text-[0.8rem] text-muted hover:text-text transition-colors">
                                    Or contact enterprise sales
                                </a>
                            @endif
                        @endif
                    </div>
                </article>
            @endforeach
        </div>

        <p class="mt-6 text-center text-[0.8rem] text-faint">
            Secure subscription billing powered by Stripe Sandbox. Use test card <span class="font-mono text-muted">4242 4242 4242 4242</span> during sandbox evaluation.
        </p>
    </div>
</section>
