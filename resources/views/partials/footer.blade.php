@php
    $brand = config('marblesequence.brand');
    $offices = config('marblesequence.offices');
    $socials = config('marblesequence.socials');
@endphp

<footer class="relative overflow-hidden border-t border-line bg-bg-raised">
    <div class="container-oz pt-16 pb-10 lg:pt-20">
        <div class="grid gap-12 lg:grid-cols-[1.25fr_1.75fr]">
            <div class="max-w-sm">
                <x-brand-logo />
                <p class="mt-4 text-[0.92rem] leading-relaxed text-muted">
                    {{ $brand['tagline'] }}
                </p>

                <form method="POST"
                      action="{{ route('newsletter.subscribe') }}"
                      class="mt-6"
                      data-newsletter-form
                      data-formspree-url="{{ config('services.formspree.enabled') ? config('services.formspree.newsletter') : '' }}"
                      novalidate>
                    @csrf
                    <label for="footer-email" class="label">Platform updates, monthly</label>
                    <div class="flex gap-2">
                        <input id="footer-email" name="email" type="email" class="input" placeholder="Enter your email" autocomplete="email" required>
                        <button type="submit" class="btn btn-secondary flex-none">Subscribe</button>
                    </div>
                    <p class="mt-2 min-h-5 text-[0.8rem] text-muted" data-form-status aria-live="polite">
                        @if (session('newsletter_status'))
                            <span class="text-ok">{{ session('newsletter_status') }}</span>
                        @endif
                    </p>
                </form>

                <div class="mt-5 flex flex-wrap gap-2">
                    @foreach ($socials as $social)
                        <a href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer"
                           class="badge gap-1.5 hover:border-line-strong hover:text-text transition-colors"
                           aria-label="MarbleSequence on {{ $social['label'] }}">
                            <x-icon :name="$social['icon']" class="h-3.5 w-3.5 flex-none"/>
                            <span>{{ $social['label'] }}</span>
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="grid grid-cols-2 gap-8 sm:grid-cols-3">
                <div>
                    <h2 class="mono-label">Explore</h2>
                    <ul class="mt-4 grid gap-2.5">
                        <li><a class="footer-link" href="{{ route('product') }}">Product</a></li>
                        <li><a class="footer-link" href="{{ route('workflows') }}">Developer Workflows</a></li>
                        <li><a class="footer-link" href="{{ route('home') }}#governance">RBAC Governance</a></li>
                        <li><a class="footer-link" href="{{ route('pricing') }}">Commercial Plans</a></li>
                    </ul>
                </div>
                <div>
                    <h2 class="mono-label">Company</h2>
                    <ul class="mt-4 grid gap-2.5">
                        <li><a class="footer-link" href="{{ route('company') }}">About Us</a></li>
                        <li><a class="footer-link" href="{{ route('company') }}#founder">Founder</a></li>
                        <li><a class="footer-link" href="{{ route('company') }}#offices">Global Offices</a></li>
                        <li><a class="footer-link" href="{{ route('contact') }}">Contact Enterprise</a></li>
                        <li><a class="footer-link" href="{{ route('home') }}#faq">Developer FAQ</a></li>
                    </ul>
                </div>
                <div>
                    <h2 class="mono-label">Legal</h2>
                    <ul class="mt-4 grid gap-2.5">
                        <li><a class="footer-link" href="{{ route('privacy') }}">Privacy Policy</a></li>
                        <li><a class="footer-link" href="{{ route('terms') }}">Terms &amp; Conditions</a></li>
                        <li><button type="button" class="footer-link text-left" data-open-cookie-settings>Cookie Preferences</button></li>
                        <li><a class="footer-link" href="{{ route('contact') }}">Support</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="mt-12 grid gap-4 rounded-2xl border border-line bg-surface p-5 sm:grid-cols-2 lg:p-6">
            @foreach ($offices as $office)
                <div class="flex flex-col gap-1.5">
                    <div class="flex items-center gap-2">
                        <span class="mono-label text-accent-ink">{{ $office['badge'] }}</span>
                    </div>
                    <p class="text-[0.92rem] font-medium text-text">{{ $office['legal_name'] }}</p>
                    <p class="text-[0.83rem] text-muted">{{ $office['address'] }}</p>
                    <a href="tel:{{ $office['phone_href'] }}" class="mt-0.5 inline-flex w-fit items-center gap-1.5 font-mono text-[0.8rem] text-muted hover:text-text">
                        <x-icon name="phone" class="h-3.5 w-3.5"/>
                        {{ $office['phone'] }}
                    </a>
                </div>
            @endforeach
        </div>

        <div class="mt-10 flex flex-col gap-4 border-t border-line pt-6 text-[0.83rem] text-faint sm:flex-row sm:items-center sm:justify-between">
            <p>© {{ now()->year }} {{ $brand['company'] }}. Founded {{ $brand['founded_date'] }} by {{ $brand['founder'] }}.</p>
            <div class="flex flex-wrap items-center gap-5">
                <a class="footer-link text-[0.83rem]" href="{{ route('privacy') }}">Privacy</a>
                <a class="footer-link text-[0.83rem]" href="{{ route('terms') }}">Terms</a>
                <a class="footer-link text-[0.83rem]" href="{{ route('sitemap') }}">Sitemap</a>
            </div>
        </div>
    </div>
</footer>
