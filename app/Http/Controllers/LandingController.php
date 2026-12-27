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
            'nvidiaStack' => config('marblesequence.nvidia_stack'),
            'workflowSteps' => config('marblesequence.workflow_steps'),
            'rbacRoles' => config('marblesequence.rbac_roles'),
            'governancePillars' => config('marblesequence.governance_pillars'),
            'plans' => config('marblesequence.plans'),
            'faqs' => config('marblesequence.faqs'),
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

    public function nvidia(): View
    {
        return view('landing.nvidia', [
            'brand' => config('marblesequence.brand'),
            'nvidiaStack' => config('marblesequence.nvidia_stack'),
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
            'selectedPlan' => $request->query('plan', 'endpoint'),
            'selectedOffice' => $request->query('office', 'usa'),
        ]);
    }

    public function submitContact(Request $request): RedirectResponse
    {
        $rules = [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'company' => ['nullable', 'string', 'max:140'],
            'role' => ['nullable', 'string', 'max:100'],
            'plan_interest' => ['nullable', 'string', 'in:developer,endpoint,enterprise'],
            'office' => ['required', 'string', 'in:usa,sri_lanka'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ];

        if (config('services.turnstile.enabled')) {
            $rules['cf-turnstile-response'] = ['required', new CloudflareTurnstile];
        }

        $validated = $request->validate($rules);
        unset($validated['cf-turnstile-response']);

        $inquiry = ContactInquiry::create($validated);

        try {
            Mail::to(config('mail.admin_address'))->send(new ContactInquiryReceived($inquiry));
        } catch (\Throwable $e) {
            Log::warning('Contact inquiry email could not be sent via SMTP: '.$e->getMessage());
        }

        return redirect()
            ->route('contact')
            ->with('contact_success', 'Thank you, '.$validated['name'].'. Your inquiry has been received by our '.($validated['office'] === 'sri_lanka' ? 'Kandy, Sri Lanka' : 'San Francisco, USA').' team.');
    }

    public function subscribeNewsletter(Request $request): JsonResponse|RedirectResponse
    {
        $rules = [
            'email' => ['required', 'email', 'max:160'],
        ];

        if (config('services.turnstile.enabled')) {
            $rules['cf-turnstile-response'] = ['required', new CloudflareTurnstile];
        }

        $validated = $request->validate($rules);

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
            'title' => 'Terms of Service',
            'subtitle' => 'Service scope, governance commitments, and acceptable use for the MarbleSequence platform.',
            'brand' => config('marblesequence.brand'),
            'offices' => config('marblesequence.offices'),
        ]);
    }
}
