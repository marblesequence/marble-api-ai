<?php

namespace Tests\Feature;

use App\Mail\ContactInquiryReceived;
use App\Mail\NewsletterSubscribed;
use Database\Seeders\MarbleSequenceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class TurnstileAndMailTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(MarbleSequenceSeeder::class);
    }

    public function test_public_pitch_pages_contain_no_proposed_wording(): void
    {
        foreach (['/', '/platform', '/nvidia-architecture', '/workflows', '/pricing', '/company', '/contact', '/privacy', '/terms'] as $uri) {
            $response = $this->get($uri);
            $response->assertStatus(200);
            $content = strtolower($response->getContent());
            $this->assertStringNotContainsString('proposed', $content, "Found 'proposed' on {$uri}");
            $this->assertStringNotContainsString('out of scope', $content, "Found 'out of scope' on {$uri}");
            $this->assertStringNotContainsString('sample telemetry', $content, "Found 'sample telemetry' on {$uri}");
            $this->assertStringNotContainsString('seeded demonstration', $content, "Found 'seeded demonstration' on {$uri}");
        }
    }

    public function test_turnstile_rejects_missing_and_invalid_tokens_when_enabled(): void
    {
        Config::set('services.turnstile.enabled', true);
        Config::set('services.turnstile.secret_key', 'test-secret');

        Http::fake([
            'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response(['success' => false], 200),
        ]);

        // Contact form missing token
        $this->post('/contact', [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'office' => 'usa',
            'message' => 'Interested in enterprise onboarding for our ML team.',
        ])->assertSessionHasErrors('cf-turnstile-response');

        // Contact form invalid token
        $this->post('/contact', [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'office' => 'usa',
            'message' => 'Interested in enterprise onboarding for our ML team.',
            'cf-turnstile-response' => 'invalid-token',
        ])->assertSessionHasErrors('cf-turnstile-response');

        // Newsletter invalid token
        $this->postJson('/newsletter', [
            'email' => 'jane@example.com',
            'cf-turnstile-response' => 'invalid-token',
        ])->assertStatus(422)->assertJsonValidationErrors('cf-turnstile-response');

        // Login invalid token
        $this->post('/login', [
            'email' => 'admin@marblesequence.com',
            'password' => 'password',
            'cf-turnstile-response' => 'invalid-token',
        ])->assertSessionHasErrors('cf-turnstile-response');
        $this->assertGuest();
    }

    public function test_turnstile_passes_and_smtp_mailables_dispatch_on_valid_submissions(): void
    {
        Config::set('services.turnstile.enabled', true);
        Config::set('services.turnstile.secret_key', 'test-secret');
        Mail::fake();

        Http::fake([
            'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response(['success' => true], 200),
        ]);

        // Contact form
        $this->post('/contact', [
            'name' => 'Tariq Silva',
            'email' => 'tariq@enterprise.io',
            'company' => 'CloudPeak AI',
            'role' => 'VP Engineering',
            'plan_interest' => 'enterprise',
            'office' => 'usa',
            'message' => 'Looking to roll out MarbleSequence across 14 inference endpoints.',
            'cf-turnstile-response' => 'valid-token',
        ])->assertRedirect(route('contact'))->assertSessionHas('contact_success');

        Mail::assertSent(ContactInquiryReceived::class);

        // Newsletter form
        $this->postJson('/newsletter', [
            'email' => 'tariq@enterprise.io',
            'cf-turnstile-response' => 'valid-token',
        ])->assertStatus(201)->assertJson(['status' => 'subscribed']);

        Mail::assertSent(NewsletterSubscribed::class);

        // Login form
        $this->post('/login', [
            'email' => 'admin@marblesequence.com',
            'password' => 'password',
            'cf-turnstile-response' => 'valid-token',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticated();
    }
}
