<?php

namespace Tests\Feature;

use App\Models\BillingInvoice;
use App\Models\Subscription;
use App\Models\User;
use Database\Seeders\MarbleSequenceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class BillingAndMigrationsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(MarbleSequenceSeeder::class);
    }

    public function test_local_stripe_sandbox_checkout_approve_and_decline_flows(): void
    {
        Config::set('services.stripe.secret', 'sk_test_replace_with_your_stripe_sandbox_secret');
        $admin = User::where('email', 'admin@marblesequence.com')->firstOrFail();

        $this->actingAs($admin)->get('/dashboard/billing')
            ->assertStatus(200)
            ->assertSee('Stripe Billing Active')
            ->assertDontSee('Sandbox')
            ->assertDontSee('4242 4242 4242 4242')
            ->assertSee('INV-MS-2026-0001');

        // Start checkout -> redirects to checkout screen without sandbox/dummy card details
        $res = $this->actingAs($admin)->post('/dashboard/billing/checkout', [
            'plan_key' => 'enterprise',
            'billing_interval' => 'annual',
        ]);

        $invoice = BillingInvoice::where('plan_name', 'Enterprise Plan')->latest()->firstOrFail();
        $res->assertRedirect(route('dashboard.billing.sandbox', $invoice));

        $this->actingAs($admin)->get(route('dashboard.billing.sandbox', $invoice))
            ->assertStatus(200)
            ->assertSee('Secured by Stripe')
            ->assertDontSee('Test Mode')
            ->assertDontSee('4242 4242 4242 4242')
            ->assertDontSee('4000 0000 0000 0002')
            ->assertDontSee('Sandbox');

        // Decline card fails cleanly
        $this->actingAs($admin)->post(route('dashboard.billing.sandbox.complete', $invoice), [
            'cardholder_name' => 'Kavin Rajendran',
            'card_number' => '4000 0000 0000 0002',
            'card_expiry' => '12/29',
            'card_cvc' => '424',
        ])->assertSessionHasErrors('card_number');
        $this->assertSame('failed', $invoice->fresh()->status);

        // Approve card succeeds and activates subscription
        $this->actingAs($admin)->post(route('dashboard.billing.sandbox.complete', $invoice), [
            'cardholder_name' => 'Kavin Rajendran',
            'card_number' => '4242 4242 4242 4242',
            'card_expiry' => '12/29',
            'card_cvc' => '424',
        ])->assertRedirect(route('dashboard.billing.index'));

        $this->assertSame('paid', $invoice->fresh()->status);
        $this->assertSame('4242', $invoice->fresh()->payment_method_last4);
        $this->assertDatabaseHas('subscriptions', [
            'user_id' => $admin->id,
            'plan_key' => 'enterprise',
            'billing_interval' => 'annual',
            'status' => 'active',
        ]);

        // Invoice receipt page renders
        $this->actingAs($admin)->get(route('dashboard.billing.invoice', $invoice))
            ->assertStatus(200)
            ->assertSee($invoice->invoice_number);
    }

    public function test_live_stripe_api_checkout_and_webhook_signature(): void
    {
        Config::set('services.stripe.secret', 'sk_test_mock_real_key_12345');
        Config::set('services.stripe.webhook_secret', 'whsec_test_secret');

        Http::fake([
            'https://api.stripe.com/v1/checkout/sessions' => Http::response([
                'id' => 'cs_test_remote_999',
                'url' => 'https://checkout.stripe.com/c/pay/cs_test_remote_999',
            ], 200),
            'https://api.stripe.com/v1/checkout/sessions/cs_test_remote_999' => Http::response([
                'id' => 'cs_test_remote_999',
                'payment_status' => 'paid',
                'customer' => 'cus_remote_1',
                'subscription' => 'sub_remote_1',
                'metadata' => ['plan_key' => 'endpoint'],
            ], 200),
        ]);

        $admin = User::where('email', 'admin@marblesequence.com')->firstOrFail();

        $this->actingAs($admin)->post('/dashboard/billing/checkout', [
            'plan_key' => 'endpoint',
            'billing_interval' => 'monthly',
        ])->assertRedirect('https://checkout.stripe.com/c/pay/cs_test_remote_999');

        $invoice = BillingInvoice::where('stripe_session_id', 'cs_test_remote_999')->firstOrFail();

        // Invalid webhook signature rejected
        $payload = json_encode([
            'type' => 'checkout.session.completed',
            'data' => ['object' => ['id' => 'cs_test_remote_999', 'metadata' => ['plan_key' => 'endpoint']]],
        ]);
        $this->postJson('/stripe/webhook', json_decode($payload, true), [
            'Stripe-Signature' => 't=123,v1=invalid',
        ])->assertStatus(400);

        // Valid webhook signature succeeds and marks invoice paid
        $timestamp = time();
        $sig = hash_hmac('sha256', $timestamp.'.'.$payload, 'whsec_test_secret');

        $this->call('POST', '/stripe/webhook', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_STRIPE_SIGNATURE' => "t={$timestamp},v1={$sig}",
        ], $payload)->assertStatus(200)->assertJson(['received' => true]);

        $this->assertSame('paid', $invoice->fresh()->status);
    }

    public function test_viewer_cannot_checkout_billing_plans(): void
    {
        $viewer = User::where('email', 'viewer@marblesequence.com')->firstOrFail();
        $this->actingAs($viewer)->post('/dashboard/billing/checkout', [
            'plan_key' => 'endpoint',
            'billing_interval' => 'monthly',
        ])->assertStatus(403);
    }

    public function test_auto_deploy_migration_route_and_admin_migration_manager(): void
    {
        Config::set('services.deploy.migrate_token', 'secret-deploy-token-test');

        // Unauthenticated without token is forbidden
        $this->get('/deploy/migrate')->assertStatus(403);
        $this->get('/deploy/migrate?token=wrong')->assertStatus(403);

        // Valid token auto-runs migrations and renders report
        $this->get('/deploy/migrate?token=secret-deploy-token-test')
            ->assertStatus(200)
            ->assertSee('Automatic Migration Deployment Complete')
            ->assertSee('2026_01_03_000001_create_billing_tables');

        // JSON mode works for CI/CD webhooks
        $this->getJson('/deploy/migrate?token=secret-deploy-token-test')
            ->assertStatus(200)
            ->assertJsonStructure(['status', 'output', 'summary', 'migrations']);

        // Non-admin forbidden from dashboard migrations manager
        $dev = User::where('email', 'dev@marblesequence.com')->firstOrFail();
        $this->actingAs($dev)->get('/dashboard/migrations')->assertStatus(403);
        $this->actingAs($dev)->post('/dashboard/migrations/run')->assertStatus(403);

        // Admin can open manager and trigger actions
        $admin = User::where('email', 'admin@marblesequence.com')->firstOrFail();
        $this->actingAs($admin)->get('/dashboard/migrations')
            ->assertStatus(200)
            ->assertSee('Database Migrations &amp; Deployment', false)
            ->assertSee('Run Pending Migrations');

        $this->actingAs($admin)->post('/dashboard/migrations/run')
            ->assertRedirect(route('dashboard.migrations.index'))
            ->assertSessionHas('migration_output');

        $this->actingAs($admin)->post('/dashboard/migrations/cache-clear')
            ->assertRedirect(route('dashboard.migrations.index'))
            ->assertSessionHas('status');
    }

    public function test_standalone_cpanel_migration_runner_route_and_buttons(): void
    {
        Config::set('services.deploy.migrate_token', 'cpanel-token-xyz');

        // Locked view renders without exposing DB details or action buttons
        $this->get('/cpanel/migrations')
            ->assertStatus(200)
            ->assertSee('Unlock Migration Console')
            ->assertDontSee('Run Migrations');

        // Invalid token blocked on POST actions
        $this->post('/cpanel/migrations/run', ['token' => 'wrong'])->assertStatus(403);
        $this->post('/cpanel/migrations/seed', ['token' => 'wrong'])->assertStatus(403);
        $this->post('/cpanel/migrations/cache-clear', ['token' => 'wrong'])->assertStatus(403);

        // Unlocked view shows Run Migrations button and migration list
        $this->get('/cpanel/migrations?token=cpanel-token-xyz')
            ->assertStatus(200)
            ->assertSee('Run Migrations')
            ->assertSee('Run Seeder')
            ->assertSee('Clear Caches')
            ->assertSee('2026_01_03_000001_create_billing_tables');

        // Run Migrations button executes cleanly without sessions
        $this->post('/cpanel/migrations/run', ['token' => 'cpanel-token-xyz'])
            ->assertStatus(200)
            ->assertSee('Database migrations executed.')
            ->assertSee('Artisan Output');

        // Clear Caches button executes cleanly
        $this->post('/cpanel/migrations/cache-clear', ['token' => 'cpanel-token-xyz'])
            ->assertStatus(200)
            ->assertSee('Application caches cleared.');
    }
}
