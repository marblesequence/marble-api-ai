<?php

namespace App\Services;

use App\Models\BillingInvoice;
use App\Models\User;
use Illuminate\Support\Facades\Http;

class StripeSandboxService
{
    public function hasRealSandboxKeys(): bool
    {
        $secret = (string) config('services.stripe.secret', '');

        return (str_starts_with($secret, 'sk_test_') || str_starts_with($secret, 'sk_live_'))
            && ! str_contains($secret, 'replace_with');
    }

    public function catalogPlans(): array
    {
        return [
            'developer' => [
                'key' => 'developer',
                'name' => 'Developer',
                'description' => 'Starter plan with API usage tracking and up to 5 registered models.',
                'monthly_cents' => 0,
                'annual_cents' => 0,
                'features' => [
                    'Up to 5 registered models',
                    '3 managed API endpoints',
                    '5 tracked API keys',
                    '7-day request history',
                ],
            ],
            'endpoint' => [
                'key' => 'endpoint',
                'name' => 'Model Endpoint Management',
                'description' => 'Centralized registry, endpoint governance, and analytics for AI & MLOps teams.',
                'monthly_cents' => 14900,
                'annual_cents' => 142800,
                'featured' => true,
                'features' => [
                    'Unlimited models & endpoints',
                    'Full API key ownership lifecycle',
                    '90-day searchable request ledger',
                    'Up to 15 seats across 4 RBAC roles',
                ],
            ],
            'enterprise' => [
                'key' => 'enterprise',
                'name' => 'Enterprise Inference Management',
                'description' => 'Full governance, extended SQL retention, and dedicated inference architecture onboarding.',
                'monthly_cents' => 49900,
                'annual_cents' => 478800,
                'features' => [
                    'Unlimited seats & custom RBAC audits',
                    'Extended request log retention',
                    'Dedicated inference architecture onboarding',
                    'Dedicated SF & Kandy engineering support',
                ],
            ],
        ];
    }

    public function createCheckoutSession(
        User $user,
        array $plan,
        string $interval,
        BillingInvoice $invoice,
        string $successUrl,
        string $cancelUrl
    ): array {
        $amountCents = $interval === 'annual' ? $plan['annual_cents'] : $plan['monthly_cents'];
        $stripeInterval = $interval === 'annual' ? 'year' : 'month';
        $currency = strtolower((string) config('services.stripe.currency', 'usd'));

        $response = Http::withToken((string) config('services.stripe.secret'))
            ->asForm()
            ->timeout(12)
            ->post('https://api.stripe.com/v1/checkout/sessions', [
                'mode' => 'subscription',
                'customer_email' => $user->email,
                'success_url' => $successUrl.'?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => $cancelUrl,
                'line_items[0][price_data][currency]' => $currency,
                'line_items[0][price_data][unit_amount]' => $amountCents,
                'line_items[0][price_data][recurring][interval]' => $stripeInterval,
                'line_items[0][price_data][product_data][name]' => 'MarbleSequence - '.$plan['name'],
                'line_items[0][quantity]' => 1,
                'metadata[invoice_id]' => (string) $invoice->id,
                'metadata[user_id]' => (string) $user->id,
                'metadata[plan_key]' => $plan['key'],
                'metadata[interval]' => $interval,
            ]);

        if (! $response->successful()) {
            throw new \RuntimeException('Stripe Sandbox API error: '.$response->body());
        }

        return [
            'id' => (string) $response->json('id'),
            'url' => (string) $response->json('url'),
        ];
    }

    public function retrieveCheckoutSession(string $sessionId): ?array
    {
        if (! $this->hasRealSandboxKeys()) {
            return null;
        }

        $response = Http::withToken((string) config('services.stripe.secret'))
            ->timeout(10)
            ->get('https://api.stripe.com/v1/checkout/sessions/'.$sessionId);

        if (! $response->successful()) {
            return null;
        }

        return $response->json();
    }

    public function verifyWebhookSignature(string $payload, string $sigHeader): bool
    {
        $secret = (string) config('services.stripe.webhook_secret', '');
        if ($secret === '' || $sigHeader === '') {
            return false;
        }

        $parts = [];
        foreach (explode(',', $sigHeader) as $item) {
            [$k, $v] = array_pad(explode('=', trim($item), 2), 2, '');
            $parts[$k] = $v;
        }

        if (empty($parts['t']) || empty($parts['v1'])) {
            return false;
        }

        $signedPayload = $parts['t'].'.'.$payload;
        $expected = hash_hmac('sha256', $signedPayload, $secret);

        return hash_equals($expected, $parts['v1']);
    }
}
