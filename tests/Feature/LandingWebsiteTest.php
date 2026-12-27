<?php

namespace Tests\Feature;

use App\Models\ContactInquiry;
use App\Models\NewsletterSubscriber;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingWebsiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_landing_pages_render_successfully(): void
    {
        $routes = [
            '/',
            '/platform',
            '/nvidia-architecture',
            '/workflows',
            '/pricing',
            '/company',
            '/contact',
            '/login',
            '/privacy',
            '/terms',
        ];

        foreach ($routes as $uri) {
            $response = $this->get($uri);
            $response->assertStatus(200);
        }
    }

    public function test_home_and_company_pages_display_ba_report_facts(): void
    {
        $home = $this->get('/');
        $home->assertStatus(200)
            ->assertSee('MarbleSequence')
            ->assertSee('NVIDIA Dynamo')
            ->assertSee('NVIDIA NIM')
            ->assertSee('NVIDIA Triton')
            ->assertSee('NVIDIA TensorRT-LLM')
            ->assertSee('NVIDIA CUDA')
            ->assertSee('Marble Sequence Technologies Inc.')
            ->assertSee('Marble Sequence Technologies (Pvt) Ltd')
            ->assertSee('101 California Street')
            ->assertSee('No. 42, Peradeniya Road')
            ->assertSee('+1 415 104 0247')
            ->assertSee('+94 81 083 0247')
            ->assertSee('Kavin Rajendran')
            ->assertSee('February 19, 2024')
            ->assertSee('https://www.facebook.com/marblesequence/', false)
            ->assertSee('https://medium.com/@marblesequence', false)
            ->assertSee('https://www.youtube.com/@MarbleSequenceTechnologies', false)
            ->assertSee('https://www.linkedin.com/company/marble-sequence-technologie/', false);

        $company = $this->get('/company');
        $company->assertStatus(200)
            ->assertSee('Kavin Rajendran')
            ->assertSee('February 19, 2024')
            ->assertSee('Marble Sequence Technologies Inc.')
            ->assertSee('Marble Sequence Technologies (Pvt) Ltd')
            ->assertSee('https://www.facebook.com/marblesequence/', false)
            ->assertSee('https://medium.com/@marblesequence', false)
            ->assertSee('https://www.youtube.com/@MarbleSequenceTechnologies', false)
            ->assertSee('https://www.linkedin.com/company/marble-sequence-technologie/', false);
    }

    public function test_contact_form_validates_and_persists_inquiry(): void
    {
        $invalid = $this->post('/contact', [
            'name' => '',
            'email' => 'not-an-email',
            'office' => 'invalid',
            'message' => 'short',
        ]);
        $invalid->assertSessionHasErrors(['name', 'email', 'office', 'message']);
        $this->assertSame(0, ContactInquiry::count());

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
    }

    public function test_newsletter_subscription_validates_saves_and_handles_duplicates(): void
    {
        $bad = $this->postJson('/newsletter', ['email' => 'bad']);
        $bad->assertStatus(422)->assertJsonValidationErrors(['email']);

        $first = $this->postJson('/newsletter', ['email' => 'dev@marblesequence.com']);
        $first->assertStatus(201)->assertJson(['status' => 'subscribed']);
        $this->assertSame(1, NewsletterSubscriber::count());

        $dup = $this->postJson('/newsletter', ['email' => 'DEV@marblesequence.com']);
        $dup->assertStatus(200)->assertJson(['status' => 'exists']);
        $this->assertSame(1, NewsletterSubscriber::count());
    }
}
