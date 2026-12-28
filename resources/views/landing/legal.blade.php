@extends('layouts.landing')

@section('title', $title.' | MarbleSequence')
@section('description', $subtitle)

@section('content')
    <section class="relative overflow-hidden border-b border-line pt-16 pb-12 lg:pt-20 lg:pb-14">
        <div class="pointer-events-none absolute inset-0 grid-bg mask-fade-radial" aria-hidden="true"></div>
        <div class="container-oz relative">
            <h1 class="h-section text-text">{{ $title }}</h1>
            <p class="lead max-w-2xl">{{ $subtitle }}</p>
            <p class="mt-4 font-mono text-[0.76rem] text-faint">Last updated: {{ now()->format('F j, Y') }} | Effective for {{ $brand['domain'] }}</p>
        </div>
    </section>

    <section class="section">
        <div class="container-oz max-w-4xl">
            <div class="card card-pad grid gap-8 text-[0.94rem] leading-relaxed text-muted">
                @if ($docType === 'privacy')
                    <div>
                        <h2 class="text-lg font-semibold text-text">1. Data Controllers</h2>
                        <p class="mt-2">
                            This Privacy Policy describes how <strong class="text-text">{{ $brand['company'] }}</strong> collects, uses, stores, and protects personal information through <span class="font-mono text-text">{{ $brand['domain'] }}</span>. Operations are jointly managed by <strong class="text-text">{{ $offices['usa']['legal_name'] }}</strong> ({{ $offices['usa']['address'] }}) for the Americas and <strong class="text-text">{{ $offices['sri_lanka']['legal_name'] }}</strong> ({{ $offices['sri_lanka']['address'] }}) for Asia-Pacific.
                        </p>
                    </div>
                    <div>
                        <h2 class="text-lg font-semibold text-text">2. Information We Collect</h2>
                        <ul class="mt-2 list-disc ps-5 space-y-1.5">
                            <li><strong class="text-text">Inquiry &amp; Contact Records:</strong> Full name, work email address, company name, role, selected plan tier, preferred regional office, and inquiry message submitted through our Contact page.</li>
                            <li><strong class="text-text">Newsletter Subscriptions:</strong> Email address and opt-in timestamp submitted through our monthly platform updates form.</li>
                            <li><strong class="text-text">Account &amp; Authentication Data:</strong> Name, work email, role assignment, hashed password, and (when using Google Sign-In) Firebase user identifier and profile picture URL.</li>
                            <li><strong class="text-text">Operational Metadata:</strong> Audit log actions, IP address, timestamps, and dashboard records managed inside your workspace.</li>
                        </ul>
                    </div>
                    <div>
                        <h2 class="text-lg font-semibold text-text">3. How We Use Information</h2>
                        <p class="mt-2">
                            We process collected data solely to deliver the MarbleSequence control-plane application, respond to sales and technical inquiries, send opted-in product announcements, authenticate authorized users, prevent abuse, and maintain billing and audit records. We do not sell personal information to third parties.
                        </p>
                    </div>
                    <div>
                        <h2 class="text-lg font-semibold text-text">4. Third-Party Service Processors</h2>
                        <ul class="mt-2 list-disc ps-5 space-y-1.5">
                            <li><strong class="text-text">Formspree:</strong> Dual-delivers contact inquiries and newsletter opt-ins to our engineering inbox alongside our SQL database.</li>
                            <li><strong class="text-text">Stripe:</strong> Processes subscription checkouts, test-mode evaluations, and invoice records. Card numbers are never stored on our application servers.</li>
                            <li><strong class="text-text">Google Firebase Authentication:</strong> Provides optional Google Sign-In identity verification for dashboard access.</li>
                            <li><strong class="text-text">Cloudflare Turnstile:</strong> Protects contact and authentication forms against automated spam and bot traffic.</li>
                        </ul>
                    </div>
                    <div>
                        <h2 class="text-lg font-semibold text-text">5. Cookies &amp; Preferences</h2>
                        <p class="mt-2">
                            We use strictly necessary cookies for session security, CSRF protection, and login state. Optional preference cookies store your light/dark theme choice and cookie consent selections. You can update your choices anytime via the <button type="button" class="text-accent-ink underline" data-open-cookie-settings>Cookie Preferences</button> control in the footer.
                        </p>
                    </div>
                    <div>
                        <h2 class="text-lg font-semibold text-text">6. Security &amp; Data Retention</h2>
                        <p class="mt-2">
                            API key secrets are stored as SHA-256 hashes with masked prefixes. Passwords are hashed using bcrypt. Account and operational records remain retained for as long as your workspace stays active or as required by legal, accounting, and audit obligations.
                        </p>
                    </div>
                    <div>
                        <h2 class="text-lg font-semibold text-text">7. Your Privacy Rights</h2>
                        <p class="mt-2">
                            Depending on your jurisdiction, you may request access to, correction of, export of, or deletion of your personal records, and you may unsubscribe from monthly updates at any time. Submit requests by emailing <a href="mailto:{{ $offices['sri_lanka']['email'] }}" class="text-accent-ink hover:underline">{{ $offices['sri_lanka']['email'] }}</a> or <a href="mailto:{{ $offices['usa']['email'] }}" class="text-accent-ink hover:underline">{{ $offices['usa']['email'] }}</a>.
                        </p>
                    </div>
                    <div>
                        <h2 class="text-lg font-semibold text-text">8. Contact Information</h2>
                        <p class="mt-2">
                            Americas: {{ $offices['usa']['legal_name'] }}, {{ $offices['usa']['address'] }} ({{ $offices['usa']['phone'] }}).<br>
                            Asia-Pacific: {{ $offices['sri_lanka']['legal_name'] }}, {{ $offices['sri_lanka']['address'] }} ({{ $offices['sri_lanka']['phone'] }}).
                        </p>
                    </div>
                @else
                    <div>
                        <h2 class="text-lg font-semibold text-text">1. Acceptance &amp; Legal Entities</h2>
                        <p class="mt-2">
                            By accessing <span class="font-mono text-text">{{ $brand['domain'] }}</span> or creating a MarbleSequence account, you agree to these Terms &amp; Conditions. Services in the Americas are provided by <strong class="text-text">{{ $offices['usa']['legal_name'] }}</strong> ({{ $offices['usa']['address'] }}). Engineering and Asia-Pacific operations are provided by <strong class="text-text">{{ $offices['sri_lanka']['legal_name'] }}</strong> ({{ $offices['sri_lanka']['address'] }}).
                        </p>
                    </div>
                    <div>
                        <h2 class="text-lg font-semibold text-text">2. Platform Scope &amp; Accounts</h2>
                        <p class="mt-2">
                            MarbleSequence provides a centralized AI Model API and Inference Management control plane covering Model Registry, API Endpoint Management, API Key records, Inference Request History, Configuration Management, and Usage Analytics. You are responsible for keeping login credentials confidential and ensuring team members are assigned appropriate RBAC roles.
                        </p>
                    </div>
                    <div>
                        <h2 class="text-lg font-semibold text-text">3. Subscriptions &amp; Stripe Billing</h2>
                        <p class="mt-2">
                            Paid subscription plans (Model Endpoint Management and Enterprise Inference Management) are billed monthly or annually in USD via Stripe. Sandbox mode checkouts do not incur real charges. Administrators may cancel active subscriptions inside the Billing module, and plan changes take effect at the start of the billing period unless stated otherwise.
                        </p>
                    </div>
                    <div>
                        <h2 class="text-lg font-semibold text-text">4. Acceptable Use</h2>
                        <ul class="mt-2 list-disc ps-5 space-y-1.5">
                            <li>Do not attempt to bypass authentication, role-based access controls, CSRF checks, or Cloudflare Turnstile protections.</li>
                            <li>Do not upload unlawful, harmful, infringing, or malicious payloads into model records, endpoint configurations, or contact forms.</li>
                            <li>Do not probe, scrape, overload, or disrupt platform endpoints or administrative routes.</li>
                        </ul>
                    </div>
                    <div>
                        <h2 class="text-lg font-semibold text-text">5. Intellectual Property</h2>
                        <p class="mt-2">
                            All MarbleSequence branding, logos, software interfaces, documentation, and platform architecture remain the intellectual property of {{ $brand['company'] }}. You retain full ownership of your organization's registered model metadata, endpoint records, and operational logs.
                        </p>
                    </div>
                    <div>
                        <h2 class="text-lg font-semibold text-text">6. Confidentiality &amp; Audit Logging</h2>
                        <p class="mt-2">
                            Administrative actions, credential lifecycle updates, and configuration revisions are recorded in your workspace audit trail to support enterprise governance. Each party agrees to safeguard non-public technical and business information shared during onboarding.
                        </p>
                    </div>
                    <div>
                        <h2 class="text-lg font-semibold text-text">7. Disclaimers &amp; Limitation of Liability</h2>
                        <p class="mt-2">
                            The platform is provided on an "as available" basis while we target high availability across our control-plane services. To the maximum extent permitted by law, {{ $brand['company'] }} is not liable for indirect, incidental, or consequential damages arising from third-party hosting outages, misconfigured customer endpoints, or unauthorized credential sharing.
                        </p>
                    </div>
                    <div>
                        <h2 class="text-lg font-semibold text-text">8. Governing Law &amp; Contact</h2>
                        <p class="mt-2">
                            These Terms are governed by the applicable laws of California, United States for agreements with {{ $offices['usa']['legal_name'] }}, and the laws of Sri Lanka for agreements with {{ $offices['sri_lanka']['legal_name'] }}. Questions regarding these Terms may be sent to <a href="mailto:{{ $offices['usa']['email'] }}" class="text-accent-ink hover:underline">{{ $offices['usa']['email'] }}</a>.
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
