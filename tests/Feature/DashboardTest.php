<?php

namespace Tests\Feature;

use App\Models\AiModel;
use App\Models\ApiEndpoint;
use App\Models\ApiKey;
use App\Models\InferenceRequest;
use App\Models\ModelConfiguration;
use App\Models\User;
use Database\Seeders\MarbleSequenceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(MarbleSequenceSeeder::class);
    }

    public function test_guest_is_redirected_from_dashboard_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/dashboard/models')->assertRedirect('/login');
        $this->get('/login')->assertStatus(200)
            ->assertSee('Administrator')
            ->assertSee('ML Engineer')
            ->assertSee('Developer')
            ->assertSee('Viewer');
    }

    public function test_authentication_flow_works_for_seeded_accounts(): void
    {
        $this->post('/login', [
            'email' => 'admin@marblesequence.com',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->post('/login', [
            'email' => 'admin@marblesequence.com',
            'password' => 'password',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticated();
        $this->get('/dashboard')->assertStatus(200)->assertSee('Kavin Rajendran');

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_all_dashboard_pages_and_search_render_for_admin(): void
    {
        $admin = User::where('email', 'admin@marblesequence.com')->firstOrFail();

        $pages = [
            '/dashboard',
            '/dashboard/models',
            '/dashboard/endpoints',
            '/dashboard/keys',
            '/dashboard/requests',
            '/dashboard/configs',
            '/dashboard/activity',
            '/dashboard/activity?tab=inquiries',
            '/dashboard/activity?tab=subscribers',
            '/dashboard/search?q=llama',
        ];

        foreach ($pages as $url) {
            $this->actingAs($admin)->get($url)->assertStatus(200);
        }
    }

    public function test_model_registry_and_endpoint_crud_with_validation(): void
    {
        $ml = User::where('email', 'ml@marblesequence.com')->firstOrFail();
        $admin = User::where('email', 'admin@marblesequence.com')->firstOrFail();

        // Register model
        $this->actingAs($ml)->post('/dashboard/models', [
            'name' => 'Test Model 7B',
            'slug' => 'ms-test-7b',
            'version' => 'v1.0.0',
            'category' => 'llm',
            'owner' => 'QA Team',
            'context_window' => 16000,
            'proposed_runtime' => 'NVIDIA Triton',
            'description' => 'QA test model',
            'status' => 'staging',
        ])->assertRedirect('/dashboard/models');

        $model = AiModel::where('slug', 'ms-test-7b')->firstOrFail();

        // Update model
        $this->actingAs($ml)->put('/dashboard/models/'.$model->id, [
            'name' => 'Test Model 7B Updated',
            'slug' => 'ms-test-7b',
            'version' => 'v1.1.0',
            'category' => 'llm',
            'owner' => 'QA Team',
            'context_window' => 32000,
            'proposed_runtime' => 'TensorRT-LLM',
            'description' => 'Updated',
            'status' => 'active',
        ])->assertRedirect('/dashboard/models');

        $this->assertDatabaseHas('ai_models', ['slug' => 'ms-test-7b', 'version' => 'v1.1.0', 'status' => 'active']);

        // Endpoint invalid URL rejected
        $this->actingAs($ml)->post('/dashboard/endpoints', [
            'name' => 'bad-endpoint',
            'url' => 'not-a-url',
            'http_method' => 'POST',
            'ai_model_id' => $model->id,
            'environment' => 'staging',
            'region' => 'us-west-1',
            'target_latency_ms' => 100,
            'status' => 'active',
        ])->assertSessionHasErrors('url');

        // Valid endpoint created
        $this->actingAs($ml)->post('/dashboard/endpoints', [
            'name' => 'qa-endpoint',
            'url' => 'https://api.marblesequence.com/v1/qa',
            'http_method' => 'POST',
            'ai_model_id' => $model->id,
            'environment' => 'staging',
            'region' => 'us-west-1',
            'target_latency_ms' => 120,
            'status' => 'active',
        ])->assertRedirect('/dashboard/endpoints');

        $endpoint = ApiEndpoint::where('name', 'qa-endpoint')->firstOrFail();

        // Only admin can delete
        $this->actingAs($ml)->delete('/dashboard/endpoints/'.$endpoint->id)->assertStatus(403);
        $this->actingAs($admin)->delete('/dashboard/endpoints/'.$endpoint->id)->assertRedirect('/dashboard/endpoints');
        $this->actingAs($admin)->delete('/dashboard/models/'.$model->id)->assertRedirect('/dashboard/models');
    }

    public function test_api_key_issuance_toggle_and_rbac(): void
    {
        $dev = User::where('email', 'dev@marblesequence.com')->firstOrFail();
        $viewer = User::where('email', 'viewer@marblesequence.com')->firstOrFail();

        // Viewer forbidden
        $this->actingAs($viewer)->post('/dashboard/keys', [
            'name' => 'Unauthorized Key',
            'owner_name' => 'Viewer',
            'owner_email' => 'viewer@marblesequence.com',
            'environment' => 'development',
            'rate_limit_rpm' => 100,
        ])->assertStatus(403);

        // Developer can issue key
        $res = $this->actingAs($dev)->post('/dashboard/keys', [
            'name' => 'Dev Integration Key',
            'owner_name' => 'Liam Carter',
            'owner_email' => 'dev@marblesequence.com',
            'environment' => 'production',
            'rate_limit_rpm' => 500,
            'description' => 'Testing API key creation',
        ]);
        $res->assertRedirect('/dashboard/keys')->assertSessionHas('new_api_key');

        $key = ApiKey::where('name', 'Dev Integration Key')->firstOrFail();
        $this->assertTrue($key->is_active);
        $this->assertStringStartsWith('ms_live_••••', $key->key_prefix);

        // Toggle revoked
        $this->actingAs($dev)->patch('/dashboard/keys/'.$key->id.'/toggle')->assertRedirect('/dashboard/keys');
        $this->assertFalse($key->fresh()->is_active);

        // Developer can delete own key
        $this->actingAs($dev)->delete('/dashboard/keys/'.$key->id)->assertRedirect('/dashboard/keys');
        $this->assertDatabaseMissing('api_keys', ['id' => $key->id]);
    }

    public function test_inference_request_calculations_export_and_config_validation(): void
    {
        $ml = User::where('email', 'ml@marblesequence.com')->firstOrFail();
        $model = AiModel::firstOrFail();

        // Log inference request and verify total_tokens calculation
        $this->actingAs($ml)->post('/dashboard/requests', [
            'ai_model_id' => $model->id,
            'status_code' => 200,
            'latency_ms' => 145,
            'prompt_tokens' => 300,
            'completion_tokens' => 215,
            'environment' => 'production',
        ])->assertRedirect('/dashboard/requests');

        $req = InferenceRequest::where('prompt_tokens', 300)->where('completion_tokens', 215)->firstOrFail();
        $this->assertSame(515, $req->total_tokens);

        // CSV export returns text/csv
        $csv = $this->actingAs($ml)->get('/dashboard/requests/export');
        $csv->assertStatus(200);
        $this->assertStringContainsString('text/csv', (string) $csv->headers->get('Content-Type'));

        // Config rejects bad JSON and out-of-range temperature
        $this->actingAs($ml)->post('/dashboard/configs', [
            'name' => 'Bad Config',
            'ai_model_id' => $model->id,
            'temperature' => 4.5,
            'top_p' => 0.9,
            'max_tokens' => 1024,
            'timeout_ms' => 10000,
            'retry_attempts' => 2,
            'extra_params_json' => '{invalid',
        ])->assertSessionHasErrors(['temperature']);

        // Valid config creation & revision increment
        $this->actingAs($ml)->post('/dashboard/configs', [
            'name' => 'QA Profile',
            'ai_model_id' => $model->id,
            'temperature' => 0.35,
            'top_p' => 0.9,
            'max_tokens' => 1024,
            'timeout_ms' => 10000,
            'retry_attempts' => 2,
            'extra_params_json' => '{"stream": true}',
            'is_active' => 1,
        ])->assertRedirect('/dashboard/configs');

        $cfg = ModelConfiguration::where('name', 'QA Profile')->firstOrFail();
        $this->assertSame(1, $cfg->revision);

        $this->actingAs($ml)->put('/dashboard/configs/'.$cfg->id, [
            'name' => 'QA Profile',
            'ai_model_id' => $model->id,
            'temperature' => 0.50,
            'top_p' => 0.95,
            'max_tokens' => 2048,
            'timeout_ms' => 12000,
            'retry_attempts' => 3,
            'extra_params_json' => '{"stream": false}',
            'is_active' => 1,
        ])->assertRedirect('/dashboard/configs');

        $this->assertSame(2, $cfg->fresh()->revision);
    }

    public function test_viewer_is_strictly_read_only(): void
    {
        $viewer = User::where('email', 'viewer@marblesequence.com')->firstOrFail();
        $model = AiModel::firstOrFail();

        $this->actingAs($viewer)->get('/dashboard')->assertStatus(200);
        $this->actingAs($viewer)->get('/dashboard/models')->assertStatus(200);
        $this->actingAs($viewer)->post('/dashboard/models', [
            'name' => 'Nope',
            'slug' => 'nope-slug',
            'version' => 'v1',
            'category' => 'llm',
            'owner' => 'Viewer',
            'context_window' => 4096,
            'status' => 'active',
        ])->assertStatus(403);
        $this->actingAs($viewer)->post('/dashboard/requests', [
            'ai_model_id' => $model->id,
            'status_code' => 200,
            'latency_ms' => 100,
            'prompt_tokens' => 10,
            'completion_tokens' => 10,
            'environment' => 'production',
        ])->assertStatus(403);
    }

    public function test_registration_and_firebase_google_auth_and_dashboard_qa_updates(): void
    {
        // Weak passwords rejected (too short, missing uppercase/number/symbol, mismatch)
        $this->post('/register', [
            'name' => 'Weak User',
            'email' => 'weak@marblesequence.com',
            'password' => 'simple',
            'password_confirmation' => 'simple',
        ])->assertSessionHasErrors('password');

        $this->post('/register', [
            'name' => 'Weak User',
            'email' => 'weak@marblesequence.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertSessionHasErrors('password');

        $this->post('/register', [
            'name' => 'Weak User',
            'email' => 'weak@marblesequence.com',
            'password' => 'StrongPass123!',
            'password_confirmation' => 'Different123!',
        ])->assertSessionHasErrors('password');

        // Strong email registration creates Developer user and signs in
        $this->post('/register', [
            'name' => 'New Dev',
            'email' => 'newdev@marblesequence.com',
            'department' => 'Platform',
            'password' => 'StrongPass123!',
            'password_confirmation' => 'StrongPass123!',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'newdev@marblesequence.com',
            'role' => 'developer',
        ]);

        // Sidebar checks: no Quick Access, no Public Site, logo goes to main site, close button present, favicon present
        $dash = $this->get('/dashboard')->assertStatus(200);
        $dash->assertDontSee('Quick Access')
            ->assertDontSee('PUBLIC SITE')
            ->assertDontSee('NVIDIA Architecture')
            ->assertSee('mobileSidebarCloseBtn', false)
            ->assertSee('favicon.png', false)
            ->assertSee('href="'.route('home').'"', false);

        // Live global search JSON returns all 5 module buckets
        $this->getJson('/dashboard/search?q=llama')
            ->assertStatus(200)
            ->assertJsonStructure(['q', 'total', 'models', 'endpoints', 'keys', 'configs', 'requests']);

        // Firebase Google Auth endpoint with mocked token verifier
        $this->post('/logout');
        $mock = \Mockery::mock(\App\Services\FirebaseTokenVerifier::class);
        $mock->shouldReceive('verify')->once()->with('fake-google-jwt')->andReturn([
            'uid' => 'firebase-uid-123',
            'email' => 'googleuser@marblesequence.com',
            'name' => 'Google Engineer',
            'picture' => 'https://example.com/avatar.png',
            'email_verified' => true,
        ]);
        $this->app->instance(\App\Services\FirebaseTokenVerifier::class, $mock);

        $this->postJson('/auth/firebase', ['id_token' => 'fake-google-jwt'])
            ->assertStatus(200)
            ->assertJson(['status' => 'authenticated', 'redirect' => route('dashboard.index')]);

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'googleuser@marblesequence.com',
            'firebase_uid' => 'firebase-uid-123',
            'role' => 'developer',
        ]);
    }
}
