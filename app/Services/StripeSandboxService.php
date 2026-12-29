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
                'name' => 'Developer Plan',
                'description' => 'A simple starting point for individual developers and small projects looking to manage AI models and API connections.',
                'monthly_cents' => 9900,
                'annual_cents' => 94800,
                'features' => [
                    'Manage up to 5 AI models',
                    'Connect up to 3 API endpoints',
                    'Manage up to 5 API access records',
                    'Access 7-day request history',
                    'View basic usage reports',
                    'Track model activity',
                    'Manage configurations',
                    '1 team member',
                ],
            ],
            'growth' => [
                'key' => 'growth',
                'name' => 'Growth Plan',
                'description' => 'Designed for growing teams that need more flexibility to manage AI models, API connections, access records, and service activity.',
                'monthly_cents' => 19900,
                'annual_cents' => 190800,
                'featured' => true,
                'features' => [
                    'Manage unlimited AI models',
                    'Connect multiple API endpoints',
                    'Manage API access records',
                    'Access 90-day request history',
                    'Review configuration changes',
                    'Monitor API usage',
                    'Track service performance',
                    'Support up to 15 team members',
                ],
            ],
            'enterprise' => [
                'key' => 'enterprise',
                'name' => 'Enterprise Plan',
                'description' => 'A flexible solution for larger businesses that need advanced AI service management, customised access settings, and dedicated support.',
                'monthly_cents' => 49900,
                'annual_cents' => 478800,
                'features' => [
                    'Access all Growth Plan features',
                    'Support unlimited team members',
                    'Custom access management',
                    'Extended request history',
                    'Advanced usage monitoring',
                    'Detailed performance reports',
                    'Custom onboarding support',
                    'Dedicated engineering support',
                ],
            ],
        ];
    }

    public function createCheckoutSession(
        ?User $user,
        array $plan,
        string $interval,
        ?BillingInvoice $invoice,
        string $successUrl,
        string $cancelUrl
    ): array {
        $amountCents = $interval === 'annual' ? $plan['annual_cents'] : $plan['monthly_cents'];
        $stripeInterval = $interval === 'annual' ? 'year' : 'month';
        $currency = strtolower((string) config('services.stripe.currency', 'usd'));

        $payload = [
            'mode' => 'subscription',
            'success_url' => $successUrl.'?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => $cancelUrl,
            'line_items[0][price_data][currency]' => $currency,
            'line_items[0][price_data][unit_amount]' => $amountCents,
            'line_items[0][price_data][recurring][interval]' => $stripeInterval,
            'line_items[0][price_data][product_data][name]' => 'MarbleSequence Gateway - '.$plan['name'],
            'line_items[0][quantity]' => 1,
            'metadata[invoice_id]' => (string) ($invoice?->id ?? 0),
            'metadata[user_id]' => (string) ($user?->id ?? 0),
            'metadata[plan_key]' => $plan['key'],
            'metadata[interval]' => $interval,
        ];

        if ($user && ! empty($user->email)) {
            $payload['customer_email'] = $user->email;
        }

        $response = Http::withToken((string) config('services.stripe.secret'))
            ->asForm()
            ->timeout(12)
            ->post('https://api.stripe.com/v1/checkout/sessions', $payload);

        if (! $response->successful()) {
            throw new \RuntimeException('Stripe API error: '.$response->body());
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
