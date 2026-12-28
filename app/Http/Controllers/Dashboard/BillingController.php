<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\BillingInvoice;
use App\Models\Subscription;
use App\Support\ActivityLogger;
use App\Services\StripeSandboxService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BillingController extends Controller
{
    public function __construct(protected StripeSandboxService $stripe) {}

    public function index(Request $request): View
    {
        $user = $request->user();

        $activeSubscription = Subscription::where('user_id', $user->id)
            ->whereIn('status', ['active', 'trialing'])
            ->latest()
            ->first();

        $invoices = BillingInvoice::where('user_id', $user->id)
            ->latest()
            ->paginate(10);

        $plans = $this->stripe->catalogPlans();
        $isLiveSandbox = $this->stripe->hasRealSandboxKeys();
        $selectedPlan = $request->query('plan', 'growth');
        if ($selectedPlan === 'endpoint') {
            $selectedPlan = 'growth';
        }

        return view('dashboard.billing.index', compact(
            'activeSubscription',
            'invoices',
            'plans',
            'isLiveSandbox',
            'selectedPlan'
        ));
    }

    public function checkout(Request $request): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user->isAdmin() || $user->canManageKeys(), 403, 'Viewers cannot modify billing plans.');

        $validated = $request->validate([
            'plan_key' => ['required', Rule::in(['developer', 'growth', 'endpoint', 'enterprise'])],
            'billing_interval' => ['required', Rule::in(['monthly', 'annual'])],
        ]);

        $planKey = $validated['plan_key'] === 'endpoint' ? 'growth' : $validated['plan_key'];
        $plans = $this->stripe->catalogPlans();
        $plan = $plans[$planKey];
        $interval = $validated['billing_interval'];
        $amountCents = $interval === 'annual' ? $plan['annual_cents'] : $plan['monthly_cents'];

        // Free Developer plan activates immediately
        if ($amountCents === 0) {
            Subscription::where('user_id', $user->id)->where('status', 'active')->update([
                'status' => 'canceled',
                'canceled_at' => now(),
            ]);

            Subscription::create([
                'user_id' => $user->id,
                'plan_key' => $plan['key'],
                'plan_name' => $plan['name'],
                'billing_interval' => $interval,
                'amount_cents' => 0,
                'currency' => strtolower((string) config('services.stripe.currency', 'usd')),
                'status' => 'active',
                'current_period_start' => now(),
                'current_period_end' => now()->addMonth(),
            ]);

            ActivityLogger::record('updated', 'billing', $plan['name'], 'Switched workspace to Developer plan.');

            return redirect()->route('dashboard.billing.index')->with('status', 'Activated the Developer plan.');
        }

        $invoice = BillingInvoice::create([
            'user_id' => $user->id,
            'invoice_number' => 'INV-MS-'.now()->format('Y').'-'.strtoupper(Str::random(6)),
            'plan_name' => $plan['name'],
            'billing_interval' => $interval,
            'amount_cents' => $amountCents,
            'currency' => strtolower((string) config('services.stripe.currency', 'usd')),
            'status' => 'open',
        ]);

        if ($this->stripe->hasRealSandboxKeys()) {
            try {
                $session = $this->stripe->createCheckoutSession(
                    $user,
                    $plan,
                    $interval,
                    $invoice,
                    route('dashboard.billing.success'),
                    route('dashboard.billing.cancel')
                );

                $invoice->update(['stripe_session_id' => $session['id']]);

                return redirect()->away($session['url']);
            } catch (\Throwable $e) {
                $invoice->update(['status' => 'failed']);

                return redirect()->route('dashboard.billing.index')
                    ->withErrors(['stripe' => 'Stripe Checkout could not be started: '.$e->getMessage()]);
            }
        }

        // Interactive local Stripe Sandbox fallback using official test cards
        $sessionId = 'cs_test_local_'.Str::random(18);
        $invoice->update(['stripe_session_id' => $sessionId]);

        return redirect()->route('dashboard.billing.sandbox', $invoice);
    }

    public function sandboxCheckout(Request $request, BillingInvoice $invoice): View
    {
        abort_unless($invoice->user_id === $request->user()->id || $request->user()->isAdmin(), 403);

        return view('dashboard.billing.sandbox-checkout', compact('invoice'));
    }

    public function completeSandboxCheckout(Request $request, BillingInvoice $invoice): RedirectResponse
    {
        abort_unless($invoice->user_id === $request->user()->id || $request->user()->isAdmin(), 403);

        $validated = $request->validate([
            'card_number' => ['required', 'string', 'min:12', 'max:24'],
            'card_expiry' => ['required', 'string', 'max:7'],
            'card_cvc' => ['required', 'string', 'min:3', 'max:4'],
            'cardholder_name' => ['required', 'string', 'max:120'],
        ]);

        $digits = preg_replace('/\D+/', '', $validated['card_number']) ?? '';

        if ($digits === '4000000000000002') {
            $invoice->update(['status' => 'failed']);

            return back()->withErrors(['card_number' => 'Your test card was declined (Stripe sandbox decline simulation).']);
        }

        $planKey = $this->resolvePlanKeyFromName($invoice->plan_name);
        $periodEnd = $invoice->billing_interval === 'annual' ? Carbon::now()->addYear() : Carbon::now()->addMonth();

        Subscription::where('user_id', $invoice->user_id)->where('status', 'active')->update([
            'status' => 'canceled',
            'canceled_at' => now(),
        ]);

        $subscription = Subscription::create([
            'user_id' => $invoice->user_id,
            'plan_key' => $planKey,
            'plan_name' => $invoice->plan_name,
            'billing_interval' => $invoice->billing_interval,
            'amount_cents' => $invoice->amount_cents,
            'currency' => $invoice->currency,
            'status' => 'active',
            'stripe_customer_id' => 'cus_test_local_'.$invoice->user_id,
            'stripe_subscription_id' => 'sub_test_local_'.Str::random(10),
            'stripe_session_id' => $invoice->stripe_session_id,
            'current_period_start' => now(),
            'current_period_end' => $periodEnd,
        ]);

        $invoice->update([
            'subscription_id' => $subscription->id,
            'stripe_payment_intent_id' => 'pi_test_local_'.Str::random(12),
            'status' => 'paid',
            'payment_method_brand' => str_starts_with($digits, '5') ? 'Mastercard' : 'Visa',
            'payment_method_last4' => substr($digits, -4),
            'paid_at' => now(),
        ]);

        ActivityLogger::record('paid', 'billing', $invoice->invoice_number, 'Completed Stripe Sandbox checkout for '.$invoice->plan_name.' ('.$invoice->formattedAmount().').');

        return redirect()->route('dashboard.billing.index')
            ->with('status', 'Payment succeeded via Stripe Sandbox! Subscription to '.$invoice->plan_name.' is now active.');
    }

    public function success(Request $request): RedirectResponse
    {
        $sessionId = (string) $request->query('session_id', '');
        if ($sessionId === '') {
            return redirect()->route('dashboard.billing.index');
        }

        $invoice = BillingInvoice::where('stripe_session_id', $sessionId)->first();
        $session = $this->stripe->retrieveCheckoutSession($sessionId);

        if ($invoice && $invoice->status !== 'paid' && ($session['payment_status'] ?? '') === 'paid') {
            $planKey = $session['metadata']['plan_key'] ?? $this->resolvePlanKeyFromName($invoice->plan_name);
            $periodEnd = $invoice->billing_interval === 'annual' ? Carbon::now()->addYear() : Carbon::now()->addMonth();

            Subscription::where('user_id', $invoice->user_id)->where('status', 'active')->update([
                'status' => 'canceled',
                'canceled_at' => now(),
            ]);

            $subscription = Subscription::create([
                'user_id' => $invoice->user_id,
                'plan_key' => $planKey,
                'plan_name' => $invoice->plan_name,
                'billing_interval' => $invoice->billing_interval,
                'amount_cents' => $invoice->amount_cents,
                'currency' => $invoice->currency,
                'status' => 'active',
                'stripe_customer_id' => $session['customer'] ?? null,
                'stripe_subscription_id' => $session['subscription'] ?? null,
                'stripe_session_id' => $sessionId,
                'current_period_start' => now(),
                'current_period_end' => $periodEnd,
            ]);

            $invoice->update([
                'subscription_id' => $subscription->id,
                'status' => 'paid',
                'payment_method_brand' => 'Card',
                'paid_at' => now(),
            ]);

            ActivityLogger::record('paid', 'billing', $invoice->invoice_number, 'Stripe Sandbox checkout confirmed for '.$invoice->plan_name.'.');
        }

        return redirect()->route('dashboard.billing.index')->with('status', 'Stripe Sandbox checkout completed successfully.');
    }

    public function cancel(): RedirectResponse
    {
        return redirect()->route('dashboard.billing.index')->with('status', 'Checkout was canceled. No charges were made.');
    }

    public function cancelSubscription(Request $request): RedirectResponse
    {
        abort_unless($request->user()->isAdmin(), 403, 'Only administrators can cancel subscriptions.');

        $sub = Subscription::where('user_id', $request->user()->id)
            ->whereIn('status', ['active', 'trialing'])
            ->latest()
            ->first();

        if ($sub) {
            $sub->update([
                'status' => 'canceled',
                'canceled_at' => now(),
            ]);
            ActivityLogger::record('canceled', 'billing', $sub->plan_name, 'Canceled subscription.');
        }

        return redirect()->route('dashboard.billing.index')->with('status', 'Subscription canceled.');
    }

    public function invoice(Request $request, BillingInvoice $invoice): View
    {
        abort_unless($invoice->user_id === $request->user()->id || $request->user()->isAdmin(), 403);
        $invoice->load('user');

        return view('dashboard.billing.invoice', compact('invoice'));
    }

    private function resolvePlanKeyFromName(string $name): string
    {
        return match (true) {
            str_contains(strtolower($name), 'enterprise') => 'enterprise',
            str_contains(strtolower($name), 'growth'),
            str_contains(strtolower($name), 'endpoint') => 'growth',
            default => 'developer',
        };
    }
}
