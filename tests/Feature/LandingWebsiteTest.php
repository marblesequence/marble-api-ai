<?php

namespace Tests\Feature;

use App\Models\ContactInquiry;
use App\Models\NewsletterSubscriber;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class LandingWebsiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_landing_pages_render_successfully(): void
    {
        $routes = [
            '/',
            '/marble-x1',
            '/platform',
            '/workflows',
            '/pricing',
            '/company',
            '/contact',
            '/login',
            '/register',
            '/privacy',
            '/terms',
        ];

        foreach ($routes as $uri) {
            $response = $this->get($uri);
            $response->assertStatus(200);
        }

        // Legacy URLs redirect cleanly to canonical /marble-x1 page
        $this->get('/nvidia-architecture')->assertRedirect('/marble-x1')->assertStatus(301);
        $this->get('/product')->assertRedirect('/marble-x1')->assertStatus(301);
        $this->get('/gateway')->assertRedirect('/marble-x1')->assertStatus(301);
    }

    public function test_nvidia_only_appears_on_product_page_and_no_long_hyphens(): void
    {
        // Marble X.1 page hosts the Planned NVIDIA integration roadmap
        $product = $this->get('/marble-x1');
        $product->assertStatus(200)
            ->assertSee('Marble X.1')
            ->assertSee('Planned Infrastructure Roadmap')
            ->assertSee('Planned NVIDIA Technology Integration')
            ->assertSee('does not host or execute the underlying AI models')
            ->assertSee('NVIDIA Dynamo')
            ->assertSee('NVIDIA NIM')
            ->assertSee('NVIDIA Triton')
            ->assertSee('NVIDIA TensorRT-LLM')
            ->assertSee('NVIDIA CUDA');

        $nonNvidiaPages = ['/', '/platform', '/workflows', '/pricing', '/company', '/contact', '/privacy', '/terms', '/login', '/register'];
        foreach ($nonNvidiaPages as $uri) {
            $content = $this->get($uri)->assertStatus(200)->getContent();
            $this->assertStringNotContainsStringIgnoringCase('nvidia', $content, "Found 'NVIDIA' on {$uri}");
            $this->assertStringNotContainsString('—', $content, "Found em dash on {$uri}");
            $this->assertStringNotContainsString('–', $content, "Found en dash on {$uri}");
            $this->assertStringNotContainsString('&mdash;', $content, "Found &mdash; on {$uri}");
            $this->assertStringNotContainsString('&ndash;', $content, "Found &ndash; on {$uri}");
        }

        $productHtml = $product->getContent();
        $this->assertStringNotContainsString('—', $productHtml);
        $this->assertStringNotContainsString('–', $productHtml);
    }

    public function test_home_company_footer_and_seo_endpoints(): void
    {
        $home = $this->get('/');
        $home->assertStatus(200)
            ->assertSee('One Place to Keep Everything Connected')
            ->assertSee('does not host or execute the underlying AI models')
            ->assertSee('Everything You Need to Manage AI Services')
            ->assertSee('Everything You Need to Manage AI Models')
            ->assertSee('AI Model Management')
            ->assertSee('API Connection Management')
            ->assertSee('API Access Management')
            ->assertSee('Request History and Tracking')
            ->assertSee('Usage and Performance Tracking')
            ->assertSee('A Simple Way to Manage Your AI Services')
            ->assertSee('Keep Your AI Services Organised and Secure')
            ->assertSee('Plans That Grow With Your Needs')
            ->assertSee('Developer Plan')
            ->assertSee('$99')
            ->assertSee('Growth Plan')
            ->assertSee('$199')
            ->assertSee('Enterprise Plan')
            ->assertSee('Custom Pricing')
            ->assertSee('Everything You Need to Know')
            ->assertSee('Bring Your AI Services Together')
            ->assertSee('Built with Llama')
            ->assertSee('meta-llama/llama-3.3-70b-instruct')
            ->assertSee('Mistral AI')
            ->assertSee('DeepSeek')
            ->assertSee('Marble Sequence Technologies Inc.')
            ->assertSee('Marble Sequence Technologies (Pvt) Ltd')
            ->assertSee('101 California Street')
            ->assertSee('No. 42, Peradeniya Road')
            ->assertSee('+1 (415) 104-0247')
            ->assertSee('+94 81 083 0247')
            ->assertSee('Kavin Rajendran')
            ->assertSee('February 19, 2024')
            ->assertSee('https://www.facebook.com/marblesequence/', false)
            ->assertSee('https://medium.com/@marblesequence', false)
            ->assertSee('https://www.youtube.com/@MarbleSequenceTechnologies', false)
            ->assertSee('https://www.linkedin.com/company/marble-sequence-technologie/', false)
            ->assertSee('Crunchbase')
            ->assertSee('F6S')
            ->assertDontSee('GitHub')
            ->assertDontSee('Open Console')
            ->assertDontSee('cf-turnstile')
            ->assertDontSee('2,126,700')
            ->assertDontSee('1.4M')
            ->assertDontSee('99.98%')
            ->assertDontSee('99.99%')
            ->assertDontSee('php artisan serve')
            ->assertDontSee('MarbleSequence ready on http://127.0.0.1:8000')
            ->assertDontSee('Laravel quickstart')
            ->assertDontSee('Daniel Carter')
            ->assertDontSee('ms-llama-3.3-70b-v2')
            ->assertDontSee('Inconsistent usage monitoring')
            ->assertSee('Cookie Notice')
            ->assertSee('app.chatwoot.com', false)
            ->assertSee('UAsnX42QrCtsuoSJLgFzE4mM', false)
            ->assertSee('Explore Marble X.1')
            ->assertSee('Marble X.1')
            ->assertDontSee('>Product<', false)
            ->assertDontSee('>Sitemap<', false);

        // Verify public pages present as an AI platform without exposing Laravel/MySQL/SQL/PHP copy
        foreach (['/', '/marble-x1', '/platform', '/workflows', '/pricing', '/company', '/contact', '/privacy', '/terms'] as $uri) {
            $body = $this->get($uri)->assertStatus(200)->getContent();
            $this->assertStringNotContainsStringIgnoringCase('laravel', $body, "Found 'Laravel' on {$uri}");
            $this->assertStringNotContainsStringIgnoringCase('mysql', $body, "Found 'MySQL' on {$uri}");
            $this->assertStringNotContainsStringIgnoringCase('sqlite', $body, "Found 'SQLite' on {$uri}");
            $this->assertStringNotContainsStringIgnoringCase('tailwind', $body, "Found 'Tailwind' on {$uri}");
            $this->assertStringNotContainsString('PHP/', $body, "Found 'PHP/' on {$uri}");
        }

        // About Us page displays Vision, Mission, Founder portrait, location & org
        $this->get('/company')
            ->assertStatus(200)
            ->assertSee('About Us')
            ->assertSee('Our Vision')
            ->assertSee('Our Mission')
            ->assertSee('kavin-rajendran.png', false)
            ->assertSee('San Francisco, United States')
            ->assertSee('Kavin Rajendran | Founder, MarbleSequence')
            ->assertSee('https://www.linkedin.com/company/marble-sequence-technologie/', false)
            ->assertSee('Marble X.1');

        // Navbar Gateway button opens in same tab and no Console link in header
        $html = $home->getContent();
        $this->assertStringNotContainsString('>Sign in<', $html);
        $this->assertStringContainsString('/pricing/checkout/developer', $html);
        $this->assertStringContainsString('/pricing/checkout/growth', $html);

        // Sitemap XML (dynamic route & physical file)
        $sitemap = $this->get('/sitemap.xml');
        $sitemap->assertStatus(200);
        $this->assertStringContainsString('xml', (string) $sitemap->headers->get('Content-Type'));
        $sitemap->assertSee('https://marblesequence.com/marble-x1', false)
            ->assertSee('https://marblesequence.com/pricing', false);

        $staticSitemap = file_get_contents(public_path('sitemap.xml'));
        $this->assertNotFalse(simplexml_load_string($staticSitemap));
        $this->assertStringContainsString('https://marblesequence.com/marble-x1', $staticSitemap);

        // robots.txt
        $robots = file_get_contents(public_path('robots.txt'));
        $this->assertStringContainsString('Disallow: /dashboard', $robots);
        $this->assertStringContainsString('Sitemap: https://marblesequence.com/sitemap.xml', $robots);
    }

    public function test_contact_form_placeholders_validation_persistence_and_formspree(): void
    {
        $this->get('/contact')
            ->assertStatus(200)
            ->assertSee('Enter your name', false)
            ->assertSee('Enter your email address', false)
            ->assertSee('Enter your message', false);

        $invalid = $this->post('/contact', [
            'name' => '',
            'email' => 'not-an-email',
            'office' => 'invalid',
            'message' => 'short',
        ]);
        $invalid->assertSessionHasErrors(['name', 'email', 'office', 'message']);
        $this->assertSame(0, ContactInquiry::count());

        Config::set('services.formspree.enabled', true);
        Config::set('services.formspree.contact', 'https://formspree.io/f/xvkrlgdv');
        Http::fake(['https://formspree.io/*' => Http::response(['ok' => true], 200)]);

        $valid = $this->post('/contact', [
            'name' => 'Amaya Fernando',
            'email' => 'amaya@example.com',
            'company' => 'Lanka AI Systems',
            'role' => 'MLOps Lead',
            'plan_interest' => 'enterprise',
            'office' => 'sri_lanka',
            'message' => 'We would like a walkthrough of the MarbleSequence control plane and RBAC roles.',
        ]);

        $valid->assertRedirect(route('contact'))
            ->assertSessionHas('contact_success');

        $this->assertDatabaseHas('contact_inquiries', [
            'email' => 'amaya@example.com',
            'company' => 'Lanka AI Systems',
            'plan_interest' => 'enterprise',
            'office' => 'sri_lanka',
        ]);

        Http::assertSent(fn ($req) => str_contains($req->url(), 'xvkrlgdv'));
    }

    public function test_newsletter_works_without_turnstile_and_forwards_to_formspree(): void
    {
        Config::set('services.turnstile.enabled', true);
        Config::set('services.formspree.enabled', true);
        Config::set('services.formspree.newsletter', 'https://formspree.io/f/xrpkjbrj');
        Http::fake(['https://formspree.io/*' => Http::response(['ok' => true], 200)]);

        $bad = $this->postJson('/newsletter', ['email' => 'bad']);
        $bad->assertStatus(422)->assertJsonValidationErrors(['email']);

        // Succeeds with NO cf-turnstile-response even when Turnstile is enabled globally
        $first = $this->postJson('/newsletter', ['email' => 'dev@marblesequence.com']);
        $first->assertStatus(201)->assertJson(['status' => 'subscribed']);
        $this->assertSame(1, NewsletterSubscriber::count());
        Http::assertSent(fn ($req) => str_contains($req->url(), 'xrpkjbrj'));

        $dup = $this->postJson('/newsletter', ['email' => 'DEV@marblesequence.com']);
        $dup->assertStatus(200)->assertJson(['status' => 'exists']);
        $this->assertSame(1, NewsletterSubscriber::count());
    }

    public function test_public_pricing_stripe_sandbox_checkout_approve_and_decline(): void
    {
        Config::set('services.stripe.secret', 'sk_test_replace_with_your_stripe_sandbox_secret');

        $this->get('/pricing')
            ->assertStatus(200)
            ->assertDontSee('Sandbox')
            ->assertDontSee('4242 4242 4242 4242');

        $this->get('/pricing/checkout/growth?interval=annual')
            ->assertStatus(200)
            ->assertSee('Growth Plan')
            ->assertSee('Secured by Stripe')
            ->assertDontSee('Sandbox')
            ->assertDontSee('Test Mode')
            ->assertDontSee('4242 4242 4242 4242')
            ->assertDontSee('4000 0000 0000 0002')
            ->assertSee('$1,908.00');

        // Decline card
        $this->post('/pricing/checkout/growth', [
            'billing_interval' => 'monthly',
            'customer_name' => 'Nadia Perera',
            'customer_email' => 'nadia@example.com',
            'card_number' => '4000 0000 0000 0002',
            'card_expiry' => '12/29',
            'card_cvc' => '424',
        ])->assertSessionHasErrors('card_number');

        // Approve card
        $this->post('/pricing/checkout/growth', [
            'billing_interval' => 'monthly',
            'customer_name' => 'Nadia Perera',
            'customer_email' => 'nadia@example.com',
            'card_number' => '4242 4242 4242 4242',
            'card_expiry' => '12/29',
            'card_cvc' => '424',
        ])->assertRedirect(route('pricing.checkout', ['plan' => 'growth', 'interval' => 'monthly']))
            ->assertSessionHas('checkout_receipt');

        $this->assertDatabaseHas('contact_inquiries', [
            'email' => 'nadia@example.com',
            'plan_interest' => 'growth',
        ]);
    }

    public function test_direct_stripe_checkout_redirects_straight_to_hosted_stripe_page(): void
    {
        Config::set('services.stripe.secret', 'sk_test_mock_direct_redirect_12345');

        Http::fake([
            'https://api.stripe.com/v1/checkout/sessions' => Http::response([
                'id' => 'cs_test_hosted_001',
                'url' => 'https://checkout.stripe.com/c/pay/cs_test_hosted_001',
            ], 200),
            'https://api.stripe.com/v1/checkout/sessions/cs_test_hosted_001' => Http::response([
                'id' => 'cs_test_hosted_001',
                'payment_status' => 'paid',
                'amount_total' => 19900,
                'customer_details' => ['name' => 'Kavin Dev', 'email' => 'kavin@example.com'],
                'metadata' => ['interval' => 'monthly'],
            ], 200),
        ]);

        $this->get('/pricing/checkout/growth?interval=monthly')
            ->assertRedirect('https://checkout.stripe.com/c/pay/cs_test_hosted_001');

        $this->get('/pricing/checkout/growth/success?session_id=cs_test_hosted_001')
            ->assertRedirect(route('pricing.checkout', ['plan' => 'growth']))
            ->assertSessionHas('checkout_receipt');

        $this->assertDatabaseHas('contact_inquiries', [
            'email' => 'kavin@example.com',
            'plan_interest' => 'growth',
        ]);
    }
}
