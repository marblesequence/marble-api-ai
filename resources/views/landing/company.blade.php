@extends('layouts.landing')

@section('title', 'Company & Offices | Marble Sequence Technologies')
@section('description', 'Learn about Marble Sequence Technologies, founded February 19, 2024 by Kavin Rajendran, with legal entities in San Francisco, USA and Kandy, Sri Lanka.')

@section('content')
    <section class="relative overflow-hidden border-b border-line pt-16 pb-16 lg:pt-24 lg:pb-20">
        <div class="pointer-events-none absolute inset-0 grid-bg mask-fade-radial" aria-hidden="true"></div>
        <div class="container-oz relative">
            <h1 class="h-display max-w-4xl text-text">
                About Us
            </h1>
            <p class="lead max-w-2xl">
                Marble Sequence Technologies is a SaaS company established on February 19, 2024. We focus on AI infrastructure and API management, helping businesses manage AI models, API connections, access details, and service activity through Marble X.1.
            </p>
        </div>
    </section>

    <section class="section pb-0">
        <div class="container-oz grid gap-6 md:grid-cols-2">
            <div class="card card-pad" data-reveal>
                <p class="mono-label text-accent-ink">Our Vision</p>
                <p class="mt-3 text-xl font-medium leading-snug text-text">
                    To create a future where businesses can manage and connect their AI services with ease.
                </p>
            </div>
            <div class="card card-pad" data-reveal>
                <p class="mono-label text-accent-ink">Our Mission</p>
                <p class="mt-3 text-xl font-medium leading-snug text-text">
                    To provide simple and organised tools that help teams manage AI models, API connections, and service activity in one place.
                </p>
            </div>
        </div>
    </section>

    <section id="founder" class="section">
        <div class="container-oz grid gap-6 lg:grid-cols-[1.15fr_0.85fr]">
            <div class="card card-pad" data-reveal>
                <p class="mono-label text-accent-ink">Founder &amp; Leadership</p>

                <div class="mt-5 flex flex-col sm:flex-row sm:items-center gap-5">
                    <img src="{{ asset('images/team/kavin-rajendran.png') }}"
                         alt="Kavin Rajendran, Founder of MarbleSequence"
                         class="h-28 w-28 sm:h-32 sm:w-32 flex-none rounded-2xl border border-line-strong object-cover object-top shadow-md"
                         width="128"
                         height="128">
                    <div class="min-w-0">
                        <h2 class="text-2xl sm:text-3xl font-semibold tracking-tight text-text">{{ $brand['founder'] }}</h2>
                        <p class="mt-1 text-[0.92rem] font-medium text-muted">Kavin Rajendran | Founder, MarbleSequence</p>
                        <div class="mt-3 flex flex-wrap items-center gap-2">
                            <span class="badge gap-1.5">
                                <x-icon name="map-pin" class="h-3.5 w-3.5 text-accent-ink"/>
                                San Francisco, United States
                            </span>
                            <a href="https://www.linkedin.com/company/marble-sequence-technologie/"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="badge badge-accent gap-1.5 hover:border-line-strong transition-colors">
                                <x-icon name="linkedin" class="h-3.5 w-3.5"/>
                                LinkedIn
                            </a>
                        </div>
                    </div>
                </div>

                <p class="mt-6 text-[0.95rem] leading-relaxed text-muted">
                    Kavin Rajendran founded Marble Sequence Technologies on February 19, 2024, to simplify AI model management, API connections, and service access for engineering teams. Operating between San Francisco and Kandy, he directs product strategy and platform architecture across Marble X.1, focusing on clear governance, role-based access control, and intelligent operational tooling for modern AI teams.
                </p>

                <dl class="mt-6 grid grid-cols-2 gap-4 border-t border-line pt-6">
                    <div>
                        <dt class="mono-label text-[0.66rem]">Founded Date</dt>
                        <dd class="mt-1 text-[0.95rem] font-medium text-text">{{ $brand['founded_date'] }}</dd>
                    </div>
                    <div>
                        <dt class="mono-label text-[0.66rem]">Domain</dt>
                        <dd class="mt-1 font-mono text-[0.9rem] text-accent-ink">{{ $brand['domain'] }}</dd>
                    </div>
                    <div>
                        <dt class="mono-label text-[0.66rem]">Primary Niche</dt>
                        <dd class="mt-1 text-[0.88rem] text-text">{{ $brand['niche'] }}</dd>
                    </div>
                    <div>
                        <dt class="mono-label text-[0.66rem]">Industry</dt>
                        <dd class="mt-1 text-[0.88rem] text-text">AI Infrastructure</dd>
                    </div>
                </dl>
            </div>

            <div class="card card-pad flex flex-col justify-between" data-reveal>
                <div>
                    <p class="mono-label">Social &amp; Citations</p>
                    <h2 class="mt-3 text-2xl font-semibold text-text">Connect with us</h2>
                    <ul class="mt-5 grid gap-3">
                        @foreach ($socials as $social)
                            <li>
                                <a href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer"
                                   class="flex items-center justify-between gap-3 rounded-xl border border-line bg-bg-raised px-4 py-3 text-[0.88rem] transition-colors hover:border-line-strong">
                                    <span class="inline-flex items-center gap-3 font-medium text-text">
                                        <span class="grid h-8 w-8 flex-none place-items-center rounded-lg border border-line bg-surface text-accent-ink">
                                            <x-icon :name="$social['icon']" class="h-4 w-4"/>
                                        </span>
                                        {{ $social['label'] }}
                                    </span>
                                    <span class="truncate font-mono text-[0.76rem] text-muted">{{ $social['handle'] }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
                <a href="{{ route('contact') }}" class="btn btn-primary mt-6 w-full">
                    Contact Our Team
                    <x-icon name="arrow-right" class="icon icon-shift"/>
                </a>
            </div>
        </div>
    </section>

    <section id="team" class="section pt-0">
        <div class="container-oz">
            <div class="section-head mb-8" data-reveal>
                <h2 class="h-section text-text">Engineering &amp; Delivery Organization</h2>
                <p class="lead">Marble Sequence Technologies operates a dual-region team spanning product leadership in California and core engineering delivery in Sri Lanka.</p>
            </div>
            <div class="grid gap-6 md:grid-cols-2">
                <article class="card card-pad" data-reveal>
                    <span class="badge badge-accent">San Francisco, United States</span>
                    <h3 class="mt-4 text-xl font-semibold text-text">Product Strategy &amp; Enterprise Partnerships</h3>
                    <p class="mt-2 text-[0.9rem] leading-relaxed text-muted">
                        Leads Marble X.1 product roadmap planning, enterprise onboarding, commercial agreements, and client architecture reviews for North American and global organizations.
                    </p>
                </article>
                <article class="card card-pad" data-reveal>
                    <span class="badge badge-accent">Kandy, Sri Lanka</span>
                    <h3 class="mt-4 text-xl font-semibold text-text">Platform Engineering &amp; Quality Assurance</h3>
                    <p class="mt-2 text-[0.9rem] leading-relaxed text-muted">
                        Builds and maintains the core AI control-plane services, API governance engine, RBAC security controls, Stripe billing integration, responsive console UI, and automated QA test suites.
                    </p>
                </article>
            </div>
        </div>
    </section>

    <section id="offices" class="section divider-x bg-bg-raised">
        <div class="container-oz">
            <div class="section-head mb-10" data-reveal>
                <h2 class="h-section text-text">Global offices</h2>
            </div>

            <!-- Dual-Region Operations Graphic SVG -->
            <div class="card mb-8 p-5 sm:p-7 overflow-x-auto" data-reveal>
                <svg viewBox="0 0 920 180" class="w-full min-w-[620px] h-auto" role="img" aria-label="San Francisco USA to Kandy Sri Lanka dual-region engineering corridor">
                    <path d="M 230 92 Q 460 12 690 92" fill="none" stroke="var(--accent-ink)" stroke-width="2" stroke-dasharray="6 6"/>
                    <text x="460" y="34" text-anchor="middle" font-family="var(--font-mono)" font-size="10.5" fill="var(--muted)">Global Engineering &amp; Enterprise Operations</text>

                    <rect x="20" y="54" width="220" height="84" rx="12" fill="var(--bg-raised)" stroke="var(--line-strong)" stroke-width="1.4"/>
                    <text x="40" y="80" font-family="var(--font-mono)" font-size="9.5" fill="var(--accent-ink)">AMERICAS HQ</text>
                    <text x="40" y="102" font-size="14" font-weight="600" fill="var(--text)">San Francisco, CA</text>
                    <text x="40" y="122" font-family="var(--font-mono)" font-size="10" fill="var(--faint)">37.79°N, 122.40°W (PST)</text>

                    <rect x="680" y="54" width="220" height="84" rx="12" fill="var(--bg-raised)" stroke="var(--line-strong)" stroke-width="1.4"/>
                    <text x="700" y="80" font-family="var(--font-mono)" font-size="9.5" fill="var(--accent-ink)">APAC ENGINEERING</text>
                    <text x="700" y="102" font-size="14" font-weight="600" fill="var(--text)">Kandy, Sri Lanka</text>
                    <text x="700" y="122" font-family="var(--font-mono)" font-size="10" fill="var(--faint)">7.29°N, 80.63°E (IST)</text>

                    <rect x="372" y="74" width="176" height="44" rx="22" fill="var(--surface-2)" stroke="var(--line-strong)" stroke-width="1"/>
                    <text x="460" y="100" text-anchor="middle" font-family="var(--font-mono)" font-size="10.5" fill="var(--text)">24/7 Follow-the-Sun</text>
                </svg>
            </div>

            <div class="grid gap-6 md:grid-cols-2">
                @foreach ($offices as $office)
                    <article class="card card-pad flex flex-col justify-between" data-reveal>
                        <div>
                            <span class="badge badge-accent">{{ $office['badge'] }}</span>
                            <h3 class="mt-4 text-xl font-semibold text-text">{{ $office['legal_name'] }}</h3>
                            <p class="mt-1 font-mono text-[0.78rem] text-faint">{{ $office['region'] }} ({{ $office['timezone'] }})</p>

                            <dl class="mt-6 grid gap-4 border-t border-line pt-5 text-[0.9rem]">
                                <div class="flex items-start gap-3">
                                    <x-icon name="map-pin" class="mt-0.5 h-4 w-4 flex-none text-accent-ink"/>
                                    <div>
                                        <dt class="sr-only">Address</dt>
                                        <dd class="text-muted">{{ $office['address'] }}</dd>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3">
                                    <x-icon name="phone" class="h-4 w-4 flex-none text-accent-ink"/>
                                    <div>
                                        <dt class="sr-only">Phone</dt>
                                        <dd><a href="tel:{{ $office['phone_href'] }}" class="font-mono text-text hover:text-accent-ink">{{ $office['phone'] }}</a></dd>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3">
                                    <x-icon name="mail" class="h-4 w-4 flex-none text-accent-ink"/>
                                    <div>
                                        <dt class="sr-only">Email</dt>
                                        <dd><a href="mailto:{{ $office['email'] }}" class="font-mono text-muted hover:text-text">{{ $office['email'] }}</a></dd>
                                    </div>
                                </div>
                            </dl>
                        </div>

                        <a href="{{ route('contact', ['office' => $office['key']]) }}" class="btn btn-secondary mt-7 w-full">
                            Message {{ $office['region'] }} Office
                        </a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
