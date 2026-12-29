<?php

namespace App\Http\Controllers;

use App\Mail\ContactInquiryReceived;
use App\Mail\NewsletterSubscribed;
use App\Models\ContactInquiry;
use App\Models\NewsletterSubscriber;
use App\Rules\CloudflareTurnstile;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function home(): View
    {
        return view('landing.home', [
            'brand' => config('marblesequence.brand'),
            'metrics' => config('marblesequence.metrics'),
            'modelsCatalog' => config('marblesequence.models_catalog'),
            'modules' => config('marblesequence.modules'),
            'personas' => config('marblesequence.personas'),
            'workflowSteps' => config('marblesequence.workflow_steps'),
            'rbacRoles' => config('marblesequence.rbac_roles'),
            'governancePillars' => config('marblesequence.governance_pillars'),
            'plans' => config('marblesequence.plans'),
            'testimonials' => config('marblesequence.testimonials'),
            'faqs' => config('marblesequence.faqs'),
        ]);
    }

    public function product(): View
    {
        return view('landing.product', [
            'brand' => config('marblesequence.brand'),
            'modules' => config('marblesequence.modules'),
            'nvidiaStack' => config('marblesequence.nvidia_stack'),
            'rbacRoles' => config('marblesequence.rbac_roles'),
            'governancePillars' => config('marblesequence.governance_pillars'),
        ]);
    }

    public function platform(): View
    {
        return view('landing.platform', [
            'brand' => config('marblesequence.brand'),
            'modules' => config('marblesequence.modules'),
            'targetMarkets' => config('marblesequence.target_markets'),
            'personas' => config('marblesequence.personas'),
            'securityStandards' => config('marblesequence.security_standards'),
            'governancePillars' => config('marblesequence.governance_pillars'),
            'rbacRoles' => config('marblesequence.rbac_roles'),
        ]);
    }

    public function workflows(): View
    {
        return view('landing.workflows', [
            'brand' => config('marblesequence.brand'),
            'workflowSteps' => config('marblesequence.workflow_steps'),
            'modelsCatalog' => config('marblesequence.models_catalog'),
        ]);
    }

    public function pricing(): View
    {
        return view('landing.pricing', [
            'brand' => config('marblesequence.brand'),
            'plans' => config('marblesequence.plans'),
            'testimonials' => config('marblesequence.testimonials'),
            'faqs' => config('marblesequence.faqs'),
            'rbacRoles' => config('marblesequence.rbac_roles'),
        ]);
    }

    public function company(): View
    {
        return view('landing.company', [
            'brand' => config('marblesequence.brand'),
            'offices' => config('marblesequence.offices'),
            'socials' => config('marblesequence.socials'),
            'targetMarkets' => config('marblesequence.target_markets'),
            'personas' => config('marblesequence.personas'),
        ]);
    }

    public function contact(Request $request): View
    {
        return view('landing.contact', [
            'brand' => config('marblesequence.brand'),
            'offices' => config('marblesequence.offices'),
            'socials' => config('marblesequence.socials'),
            'plans' => config('marblesequence.plans'),
            'selectedPlan' => $request->query('plan', 'growth'),
            'selectedOffice' => $request->query('office', 'usa'),
        ]);
    }

    public function submitContact(Request $request): JsonResponse|RedirectResponse
    {
        $rules = [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'company' => ['nullable', 'string', 'max:140'],
            'role' => ['nullable', 'string', 'max:100'],
            'plan_interest' => ['nullable', 'string', 'in:developer,growth,endpoint,enterprise'],
            'office' => ['required', 'string', 'in:usa,sri_lanka'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ];

        if (config('services.turnstile.enabled')) {
            $rules['cf-turnstile-response'] = ['required', new CloudflareTurnstile];
        }

        $validated = $request->validate($rules);
        unset($validated['cf-turnstile-response']);

        $inquiry = ContactInquiry::create($validated);

        if (! $request->boolean('_formspree_handled')
            && config('services.formspree.enabled')
            && config('services.formspree.contact')) {
            try {
                Http::acceptJson()->timeout(8)->post((string) config('services.formspree.contact'), [
                    'name' => $inquiry->name,
                    'email' => $inquiry->email,
                    'company' => $inquiry->company,
                    'role' => $inquiry->role,
                    'plan_interest' => $inquiry->plan_interest,
                    'office' => $inquiry->office,
                    'message' => $inquiry->message,
                    '_subject' => 'MarbleSequence Contact Inquiry: '.$inquiry->name,
                ]);
            } catch (\Throwable $e) {
                Log::warning('Formspree contact forwarding failed: '.$e->getMessage());
            }
        }

        try {
            Mail::to(config('mail.admin_address'))->send(new ContactInquiryReceived($inquiry));
        } catch (\Throwable $e) {
            Log::warning('Contact inquiry email could not be sent via SMTP: '.$e->getMessage());
        }

        $officeLabel = $validated['office'] === 'sri_lanka' ? 'Kandy, Sri Lanka' : 'San Francisco, USA';
        $message = 'Thank you, '.$validated['name'].'. Your inquiry has been received by our '.$officeLabel.' team.';

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'submitted',
                'message' => $message,
                'inquiry_id' => $inquiry->id,
            ], 201);
        }

        return redirect()
            ->route('contact')
            ->with('contact_success', $message);
    }

    public function subscribeNewsletter(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:160'],
        ]);

        $email = strtolower(trim($validated['email']));
        $existing = NewsletterSubscriber::where('email', $email)->first();

        if ($existing) {
            $message = 'You are already subscribed to MarbleSequence updates.';
            if ($request->expectsJson()) {
                return response()->json(['status' => 'exists', 'message' => $message]);
            }

            return back()->with('newsletter_status', $message);
        }

        $subscriber = NewsletterSubscriber::create([
            'email' => $email,
            'subscribed_at' => now(),
        ]);

        if (! $request->boolean('_formspree_handled')
            && config('services.formspree.enabled')
            && config('services.formspree.newsletter')) {
            try {
                Http::acceptJson()->timeout(8)->post((string) config('services.formspree.newsletter'), [
                    'email' => $subscriber->email,
                    'source' => 'MarbleSequence Newsletter',
                    '_subject' => 'New MarbleSequence Newsletter Subscriber',
                ]);
            } catch (\Throwable $e) {
                Log::warning('Formspree newsletter forwarding failed: '.$e->getMessage());
            }
        }

        try {
            Mail::to($subscriber->email)->send(new NewsletterSubscribed($subscriber));
        } catch (\Throwable $e) {
            Log::warning('Newsletter welcome email could not be sent via SMTP: '.$e->getMessage());
        }

        $message = 'Subscribed! Monthly platform updates will be sent to '.$email.'.';
        if ($request->expectsJson()) {
            return response()->json(['status' => 'subscribed', 'message' => $message], 201);
        }

        return back()->with('newsletter_status', $message);
    }

    public function privacy(): View
    {
        return view('landing.legal', [
            'docType' => 'privacy',
            'title' => 'Privacy Policy',
            'subtitle' => 'How Marble Sequence Technologies collects, processes, and safeguards platform and inquiry records.',
            'brand' => config('marblesequence.brand'),
            'offices' => config('marblesequence.offices'),
        ]);
    }

    public function terms(): View
    {
        return view('landing.legal', [
            'docType' => 'terms',
            'title' => 'Terms & Conditions',
            'subtitle' => 'Service scope, billing terms, governance commitments, and acceptable use for the MarbleSequence platform.',
            'brand' => config('marblesequence.brand'),
            'offices' => config('marblesequence.offices'),
        ]);
    }

    public function sitemap(): Response
    {
        $base = rtrim((string) config('marblesequence.brand.url', 'https://marblesequence.com'), '/');
        $today = now()->toDateString();

        $urls = [
            ['loc' => $base.'/', 'lastmod' => $today, 'changefreq' => 'weekly', 'priority' => '1.0'],
            ['loc' => $base.'/marble-x1', 'lastmod' => $today, 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => $base.'/platform', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['loc' => $base.'/workflows', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['loc' => $base.'/pricing', 'lastmod' => $today, 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => $base.'/company', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['loc' => $base.'/contact', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['loc' => $base.'/privacy', 'lastmod' => $today, 'changefreq' => 'yearly', 'priority' => '0.4'],
            ['loc' => $base.'/terms', 'lastmod' => $today, 'changefreq' => 'yearly', 'priority' => '0.4'],
        ];

        return response()
            ->view('landing.sitemap', ['urls' => $urls], 200)
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
