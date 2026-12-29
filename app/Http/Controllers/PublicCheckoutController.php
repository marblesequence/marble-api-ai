<?php

namespace App\Http\Controllers;

use App\Models\BillingInvoice;
use App\Models\ContactInquiry;
use App\Models\Subscription;
use App\Models\User;
use App\Services\StripeSandboxService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PublicCheckoutController extends Controller
{
    public function __construct(protected StripeSandboxService $stripe) {}

    public function show(Request $request, string $plan): View|RedirectResponse
    {
        $plan = $plan === 'endpoint' ? 'growth' : $plan;
        $catalog = $this->stripe->catalogPlans();
        abort_unless(isset($catalog[$plan]), 404);

        $interval = $request->query('interval') === 'annual' ? 'annual' : 'monthly';
        $planData = $catalog[$plan];
        $amountCents = $interval === 'annual' ? $planData['annual_cents'] : $planData['monthly_cents'];
        $hasLiveStripe = $this->stripe->hasRealSandboxKeys();
        $stripeError = null;

        if ($hasLiveStripe && ! session()->has('checkout_receipt') && ! $request->boolean('local')) {
            try {
                $session = $this->stripe->createCheckoutSession(
                    $request->user(),
                    $planData,
                    $interval,
                    null,
                    route('pricing.checkout.success', ['plan' => $plan]),
                    route('pricing')
                );

                return redirect()->away($session['url']);
            } catch (\Throwable $e) {
                $stripeError = 'Stripe Checkout could not be started: '.$e->getMessage();
            }
        }

        return view('landing.stripe-checkout', [
            'plan' => $planData,
            'interval' => $interval,
            'amountFormatted' => '$'.number_format($amountCents / 100, 2),
            'hasLiveStripe' => $hasLiveStripe,
            'receipt' => session('checkout_receipt'),
        ])->withErrors($stripeError ? ['stripe' => $stripeError] : []);
    }

    public function process(Request $request, string $plan): RedirectResponse
    {
        $plan = $plan === 'endpoint' ? 'growth' : $plan;
        $catalog = $this->stripe->catalogPlans();
        abort_unless(isset($catalog[$plan]), 404);

        $planData = $catalog[$plan];
        $hasLiveStripe = $this->stripe->hasRealSandboxKeys();

        $rules = [
            'billing_interval' => ['required', Rule::in(['monthly', 'annual'])],
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_email' => ['required', 'email', 'max:160'],
        ];

        if (! $hasLiveStripe) {
            $rules['card_number'] = ['required', 'string', 'min:12', 'max:24'];
            $rules['card_expiry'] = ['required', 'string', 'max:7'];
            $rules['card_cvc'] = ['required', 'string', 'min:3', 'max:4'];
        }

        $validated = $request->validate($rules);
        $interval = $validated['billing_interval'];
        $amountCents = $interval === 'annual' ? $planData['annual_cents'] : $planData['monthly_cents'];
        $invoiceNumber = 'INV-MS-'.now()->format('Y').'-'.strtoupper(Str::random(6));
        $currency = strtolower((string) config('services.stripe.currency', 'usd'));

        if ($hasLiveStripe) {
            $user = User::where('email', strtolower($validated['customer_email']))->first();
            $tempUser = $user ?? new User([
                'name' => $validated['customer_name'],
                'email' => $validated['customer_email'],
            ]);

            $invoice = $user ? BillingInvoice::create([
                'user_id' => $user->id,
                'invoice_number' => $invoiceNumber,
                'plan_name' => $planData['name'],
                'billing_interval' => $interval,
                'amount_cents' => $amountCents,
                'currency' => $currency,
                'status' => 'open',
            ]) : new BillingInvoice(['id' => 0]);

            try {
                $session = $this->stripe->createCheckoutSession(
                    $tempUser,
                    $planData,
                    $interval,
                    $invoice,
                    route('pricing.checkout.success', ['plan' => $plan]),
                    route('pricing.checkout', ['plan' => $plan, 'interval' => $interval])
                );

                if ($user && $invoice->exists) {
                    $invoice->update(['stripe_session_id' => $session['id']]);
                }

                return redirect()->away($session['url']);
            } catch (\Throwable $e) {
                if ($user && $invoice->exists) {
                    $invoice->update(['status' => 'failed']);
                }

                return back()->withInput()->withErrors([
                    'stripe' => 'Stripe Checkout could not be started: '.$e->getMessage(),
                ]);
            }
        }

        $digits = preg_replace('/\D+/', '', $validated['card_number']) ?? '';
        if ($digits === '4000000000000002') {
            return back()->withInput()->withErrors([
                'card_number' => 'Your card was declined. Please check your card details or try another payment method.',
            ]);
        }

        $last4 = substr($digits, -4);
        $brand = str_starts_with($digits, '5') ? 'Mastercard' : 'Visa';

        // Persist subscription & invoice if customer matches an existing account
        $user = User::where('email', strtolower($validated['customer_email']))->first();
        if ($user) {
            Subscription::where('user_id', $user->id)->where('status', 'active')->update([
                'status' => 'canceled',
                'canceled_at' => now(),
            ]);

            $periodEnd = $interval === 'annual' ? Carbon::now()->addYear() : Carbon::now()->addMonth();
            $subscription = Subscription::create([
                'user_id' => $user->id,
                'plan_key' => $planData['key'],
                'plan_name' => $planData['name'],
                'billing_interval' => $interval,
                'amount_cents' => $amountCents,
                'currency' => $currency,
                'status' => 'active',
                'stripe_customer_id' => 'cus_test_public_'.$user->id,
                'stripe_subscription_id' => 'sub_test_public_'.Str::random(10),
                'stripe_session_id' => 'cs_test_public_'.Str::random(16),
                'current_period_start' => now(),
                'current_period_end' => $periodEnd,
            ]);

            BillingInvoice::create([
                'user_id' => $user->id,
                'subscription_id' => $subscription->id,
                'invoice_number' => $invoiceNumber,
                'plan_name' => $planData['name'],
                'billing_interval' => $interval,
                'amount_cents' => $amountCents,
                'currency' => $currency,
                'status' => 'paid',
                'stripe_payment_intent_id' => 'pi_test_public_'.Str::random(12),
                'payment_method_brand' => $brand,
                'payment_method_last4' => $last4,
                'paid_at' => now(),
            ]);
        }

        // Also record checkout order in inquiries table for admin tracking
        ContactInquiry::create([
            'name' => $validated['customer_name'],
            'email' => strtolower($validated['customer_email']),
            'plan_interest' => $planData['key'],
            'office' => 'usa',
            'message' => sprintf(
                'Stripe checkout completed: %s (%s) %s. Invoice %s, %s ending %s.',
                $planData['name'],
                $interval,
                '$'.number_format($amountCents / 100, 2),
                $invoiceNumber,
                $brand,
                $last4
            ),
        ]);

        return redirect()
            ->route('pricing.checkout', ['plan' => $plan, 'interval' => $interval])
            ->with('checkout_receipt', [
                'invoice_number' => $invoiceNumber,
                'plan_name' => $planData['name'],
                'interval' => ucfirst($interval),
                'amount' => '$'.number_format($amountCents / 100, 2),
                'customer_name' => $validated['customer_name'],
                'customer_email' => strtolower($validated['customer_email']),
                'card_brand' => $brand,
                'card_last4' => $last4,
            ]);
    }

    public function success(Request $request, string $plan): RedirectResponse
    {
        $plan = $plan === 'endpoint' ? 'growth' : $plan;
        $catalog = $this->stripe->catalogPlans();
        abort_unless(isset($catalog[$plan]), 404);

        $sessionId = (string) $request->query('session_id', '');
        $session = $sessionId !== '' ? $this->stripe->retrieveCheckoutSession($sessionId) : null;
        $customerEmail = (string) ($session['customer_details']['email'] ?? $session['customer_email'] ?? '');
        $customerName = (string) ($session['customer_details']['name'] ?? 'Subscriber');
        $interval = ucfirst((string) ($session['metadata']['interval'] ?? 'Monthly'));
        $amount = isset($session['amount_total'])
            ? '$'.number_format(((int) $session['amount_total']) / 100, 2)
            : '$'.number_format($catalog[$plan]['monthly_cents'] / 100, 2);
        $invoiceNumber = 'STRIPE-'.strtoupper(Str::random(6));

        if ($customerEmail !== '') {
            ContactInquiry::create([
                'name' => $customerName,
                'email' => strtolower($customerEmail),
                'plan_interest' => $plan,
                'office' => 'usa',
                'message' => sprintf(
                    'Stripe Checkout confirmed: %s (%s) %s. Reference %s (Session %s).',
                    $catalog[$plan]['name'],
                    strtolower($interval),
                    $amount,
                    $invoiceNumber,
                    $sessionId
                ),
            ]);
        }

        return redirect()
            ->route('pricing.checkout', ['plan' => $plan])
            ->with('checkout_receipt', [
                'invoice_number' => $invoiceNumber,
                'plan_name' => $catalog[$plan]['name'],
                'interval' => $interval,
                'amount' => $amount,
                'customer_name' => $customerName,
                'customer_email' => $customerEmail,
                'card_brand' => 'Stripe',
                'card_last4' => '••••',
            ]);
    }
}
