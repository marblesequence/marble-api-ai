@extends('layouts.landing')

@section('title', 'Contact Enterprise | MarbleSequence')
@section('description', 'Submit an enterprise inquiry to Marble Sequence Technologies in San Francisco, USA or Kandy, Sri Lanka.')

@section('content')
    <section class="relative overflow-hidden border-b border-line pt-16 pb-12 lg:pt-24 lg:pb-16">
        <div class="pointer-events-none absolute inset-0 grid-bg mask-fade-radial" aria-hidden="true"></div>
        <div class="container-oz relative">
            <h1 class="h-display max-w-3xl text-text">
                Contact MarbleSequence
            </h1>
            <p class="lead max-w-2xl">
                Reach out for a dashboard walkthrough, architecture review, or custom enterprise inference management agreement. Inquiries are saved directly in our database and routed to our team via Formspree.
            </p>
        </div>
    </section>

    <section class="section">
        <div class="container-oz grid gap-8 lg:grid-cols-[1.25fr_0.75fr]">
            <div class="card card-pad" data-reveal>
                <div id="contactSuccessBanner" class="{{ session('contact_success') ? '' : 'hidden' }} mb-6 rounded-xl border border-ok/40 bg-ok/10 px-4 py-3.5 text-[0.9rem] text-ok" role="status">
                    {{ session('contact_success') }}
                </div>
                <div id="contactErrorBanner" class="hidden mb-6 rounded-xl border border-err/40 bg-err/10 px-4 py-3.5 text-[0.9rem] text-err" role="alert"></div>

                <form method="POST"
                      action="{{ route('contact.submit') }}"
                      class="grid gap-5"
                      data-contact-form
                      data-formspree-url="{{ config('services.formspree.enabled') ? config('services.formspree.contact') : '' }}"
                      novalidate>
                    @csrf
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="name" class="label">Full name <span class="text-err">*</span></label>
                            <input id="name" name="name" type="text" value="{{ old('name') }}" class="input" placeholder="Enter your name" required>
                            @error('name')<p class="mt-1.5 text-[0.8rem] text-err">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="email" class="label">Work email <span class="text-err">*</span></label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" class="input" placeholder="Enter your email address" required>
                            @error('email')<p class="mt-1.5 text-[0.8rem] text-err">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="company" class="label">Company / Organization</label>
                            <input id="company" name="company" type="text" value="{{ old('company') }}" class="input" placeholder="Enter your company name">
                            @error('company')<p class="mt-1.5 text-[0.8rem] text-err">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="role" class="label">Your role</label>
                            <input id="role" name="role" type="text" value="{{ old('role') }}" class="input" placeholder="Enter your role">
                            @error('role')<p class="mt-1.5 text-[0.8rem] text-err">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="plan_interest" class="label">Plan interest</label>
                            <select id="plan_interest" name="plan_interest" class="select">
                                <option value="developer" @selected(old('plan_interest', $selectedPlan) === 'developer')>Developer Plan ($99/mo)</option>
                                <option value="growth" @selected(in_array(old('plan_interest', $selectedPlan), ['growth', 'endpoint'], true))>Growth Plan ($199/mo)</option>
                                <option value="enterprise" @selected(old('plan_interest', $selectedPlan) === 'enterprise')>Enterprise Plan (Custom Pricing)</option>
                            </select>
                            @error('plan_interest')<p class="mt-1.5 text-[0.8rem] text-err">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="office" class="label">Preferred regional office <span class="text-err">*</span></label>
                            <select id="office" name="office" class="select" required>
                                <option value="usa" @selected(old('office', $selectedOffice) === 'usa')>United States (San Francisco, CA)</option>
                                <option value="sri_lanka" @selected(old('office', $selectedOffice) === 'sri_lanka')>Sri Lanka (Kandy)</option>
                            </select>
                            @error('office')<p class="mt-1.5 text-[0.8rem] text-err">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div>
                        <label for="message" class="label">Project or evaluation details <span class="text-err">*</span></label>
                        <textarea id="message" name="message" rows="5" class="textarea" placeholder="Enter your message" required>{{ old('message') }}</textarea>
                        @error('message')<p class="mt-1.5 text-[0.8rem] text-err">{{ $message }}</p>@enderror
                    </div>

                    <x-turnstile class="pt-1" />

                    <div class="flex flex-wrap items-center justify-between gap-4 pt-2">
                        <p class="text-[0.8rem] text-faint">Protected with Cloudflare Turnstile and CSRF validation.</p>
                        <button type="submit" class="btn btn-primary btn-lg" data-contact-submit>
                            Submit Inquiry
                            <x-icon name="send" class="h-4 w-4"/>
                        </button>
                    </div>
                </form>
            </div>

            <div class="grid gap-5 content-start">
                @foreach ($offices as $office)
                    <div class="card card-pad" data-reveal>
                        <span class="badge badge-accent">{{ $office['badge'] }}</span>
                        <h2 class="mt-3 text-lg font-semibold text-text">{{ $office['legal_name'] }}</h2>
                        <p class="mt-2 text-[0.86rem] leading-relaxed text-muted">{{ $office['address'] }}</p>
                        <div class="mt-4 grid gap-2 border-t border-line pt-4 font-mono text-[0.8rem]">
                            <a href="tel:{{ $office['phone_href'] }}" class="inline-flex items-center gap-2 text-text hover:text-accent-ink">
                                <x-icon name="phone" class="h-3.5 w-3.5 text-accent-ink"/>
                                {{ $office['phone'] }}
                            </a>
                            <a href="mailto:{{ $office['email'] }}" class="inline-flex items-center gap-2 text-muted hover:text-text">
                                <x-icon name="mail" class="h-3.5 w-3.5 text-accent-ink"/>
                                {{ $office['email'] }}
                            </a>
                        </div>
                    </div>
                @endforeach

                <div class="card card-pad" data-reveal>
                    <h2 class="text-lg font-semibold text-text">Follow MarbleSequence</h2>
                    <div class="mt-4 flex flex-wrap gap-2">
                        @foreach ($socials as $social)
                            <a href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer"
                               class="badge gap-1.5 hover:border-line-strong hover:text-text transition-colors"
                               aria-label="MarbleSequence on {{ $social['label'] }}">
                                <x-icon :name="$social['icon']" class="h-3.5 w-3.5 flex-none text-accent-ink"/>
                                <span>{{ $social['label'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
