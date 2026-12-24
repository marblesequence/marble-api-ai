<?php

namespace App\Http\Controllers;

use App\Models\BillingInvoice;
use App\Models\Subscription;
use App\Services\StripeSandboxService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class StripeWebhookController extends Controller
{
    public function handle(Request $request, StripeSandboxService $stripe): JsonResponse
    {
        $payload = $request->getContent();
        $sigHeader = (string) $request->header('Stripe-Signature', '');

        if (! $stripe->verifyWebhookSignature($payload, $sigHeader)) {
            return response()->json(['error' => 'Invalid Stripe signature'], 400);
        }

        $event = json_decode($payload, true) ?: [];
        $type = $event['type'] ?? '';
        $object = $event['data']['object'] ?? [];

        if ($type === 'checkout.session.completed') {
            $sessionId = (string) ($object['id'] ?? '');
            $invoice = $sessionId !== ''
                ? BillingInvoice::where('stripe_session_id', $sessionId)->first()
                : null;

            if ($invoice && $invoice->status !== 'paid') {
                $planKey = (string) ($object['metadata']['plan_key'] ?? 'endpoint');
                $periodEnd = $invoice->billing_interval === 'annual' ? Carbon::now()->addYear() : Carbon::now()->addMonth();

                $subscription = Subscription::updateOrCreate(
                    ['stripe_session_id' => $sessionId],
                    [
                        'user_id' => $invoice->user_id,
                        'plan_key' => $planKey,
                        'plan_name' => $invoice->plan_name,
                        'billing_interval' => $invoice->billing_interval,
                        'amount_cents' => $invoice->amount_cents,
                        'currency' => $invoice->currency,
                        'status' => 'active',
                        'stripe_customer_id' => $object['customer'] ?? null,
                        'stripe_subscription_id' => $object['subscription'] ?? null,
                        'current_period_start' => now(),
                        'current_period_end' => $periodEnd,
                    ]
                );

                $invoice->update([
                    'subscription_id' => $subscription->id,
                    'status' => 'paid',
                    'paid_at' => now(),
                ]);
            }
        }

        if ($type === 'customer.subscription.deleted') {
            $subId = (string) ($object['id'] ?? '');
            if ($subId !== '') {
                Subscription::where('stripe_subscription_id', $subId)->update([
                    'status' => 'canceled',
                    'canceled_at' => now(),
                ]);
            }
        }

        return response()->json(['received' => true]);
    }
}
