<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\AiModel;
use App\Models\ApiEndpoint;
use App\Models\ApiKey;
use App\Models\BillingInvoice;
use App\Models\InferenceRequest;
use App\Models\ModelConfiguration;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class MarbleSequenceSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password');

        $admin = User::updateOrCreate(
            ['email' => 'admin@marblesequence.com'],
            [
                'name' => 'Kavin Rajendran',
                'password' => $password,
                'role' => User::ROLE_ADMIN,
                'department' => 'Executive & Platform',
                'email_verified_at' => now(),
            ]
        );

        $mlEngineer = User::updateOrCreate(
            ['email' => 'ml@marblesequence.com'],
            [
                'name' => 'Nadia Perera',
                'password' => $password,
                'role' => User::ROLE_ML_ENGINEER,
                'department' => 'Model Serving',
                'email_verified_at' => now(),
            ]
        );

        $developer = User::updateOrCreate(
            ['email' => 'dev@marblesequence.com'],
            [
                'name' => 'Liam Carter',
                'password' => $password,
                'role' => User::ROLE_DEVELOPER,
                'department' => 'API Integrations',
                'email_verified_at' => now(),
            ]
        );

        $viewer = User::updateOrCreate(
            ['email' => 'viewer@marblesequence.com'],
            [
                'name' => 'Sana Patel',
                'password' => $password,
                'role' => User::ROLE_VIEWER,
                'department' => 'Governance & Audit',
                'email_verified_at' => now(),
            ]
        );

        $modelSeeds = [
            [
                'name' => 'Llama 3.3 70B Instruct',
                'slug' => 'ms-llama-3.3-70b-v2',
                'version' => 'v2.4.1',
                'category' => 'llm',
                'owner' => 'Core Inference Team',
                'context_window' => 128000,
                'proposed_runtime' => 'TensorRT-LLM / Triton',
                'description' => 'General-purpose instruction-tuned LLM registered for chat completions and enterprise summarization.',
                'status' => 'active',
                'endpoint_name' => 'chat-completions-prod',
                'endpoint_path' => 'https://api.marblesequence.com/v1/chat/completions',
                'env' => 'production',
                'region' => 'us-west-1',
                'latency' => 138,
            ],
            [
                'name' => 'Nemotron Super 49B',
                'slug' => 'ms-nemotron-49b-v1',
                'version' => 'v1.8.0',
                'category' => 'llm',
                'owner' => 'Platform Architecture',
                'context_window' => 128000,
                'proposed_runtime' => 'NVIDIA NIM / Dynamo',
                'description' => 'Reasoning-oriented model bound to long-context analytical workflows.',
                'status' => 'active',
                'endpoint_name' => 'reasoning-completions-prod',
                'endpoint_path' => 'https://api.marblesequence.com/v1/reasoning/completions',
                'env' => 'production',
                'region' => 'us-west-1',
                'latency' => 154,
            ],
            [
                'name' => 'Codestral 22B',
                'slug' => 'ms-mistral-codestral-22b',
                'version' => 'v2.1.3',
                'category' => 'code',
                'owner' => 'Developer Platform',
                'context_window' => 64000,
                'proposed_runtime' => 'TensorRT-LLM',
                'description' => 'Code generation and refactoring model serving IDE and CI/CD review endpoints.',
                'status' => 'active',
                'endpoint_name' => 'code-completions-prod',
                'endpoint_path' => 'https://api.marblesequence.com/v1/code/completions',
                'env' => 'production',
                'region' => 'us-east-1',
                'latency' => 96,
            ],
            [
                'name' => 'DeepSeek Coder 33B',
                'slug' => 'ms-deepseek-coder-33b',
                'version' => 'v1.5.2',
                'category' => 'code',
                'owner' => 'DevTools ML Squad',
                'context_window' => 32000,
                'proposed_runtime' => 'NVIDIA Triton',
                'description' => 'Fill-in-the-middle code completion model configured for repository indexing.',
                'status' => 'active',
                'endpoint_name' => 'code-fim-prod',
                'endpoint_path' => 'https://api.marblesequence.com/v1/code/fim',
                'env' => 'production',
                'region' => 'ap-south-1',
                'latency' => 112,
            ],
            [
                'name' => 'Qwen 2.5 VL 72B',
                'slug' => 'ms-qwen-vl-72b',
                'version' => 'v1.2.0',
                'category' => 'vision',
                'owner' => 'Multimodal Research',
                'context_window' => 32000,
                'proposed_runtime' => 'NVIDIA NIM',
                'description' => 'Vision-language model for diagram inspection, chart QA, and multimodal document tasks.',
                'status' => 'active',
                'endpoint_name' => 'vision-analyze-prod',
                'endpoint_path' => 'https://api.marblesequence.com/v1/vision/analyze',
                'env' => 'production',
                'region' => 'us-west-1',
                'latency' => 242,
            ],
            [
                'name' => 'Llama Vision 11B',
                'slug' => 'ms-llama-vision-11b',
                'version' => 'v1.1.4',
                'category' => 'vision',
                'owner' => 'Document AI Team',
                'context_window' => 16000,
                'proposed_runtime' => 'Triton / CUDA',
                'description' => 'Lightweight OCR and invoice extraction model currently undergoing staging evaluation.',
                'status' => 'staging',
                'endpoint_name' => 'vision-extract-staging',
                'endpoint_path' => 'https://staging.api.marblesequence.com/v1/vision/extract',
                'env' => 'staging',
                'region' => 'eu-central-1',
                'latency' => 176,
            ],
            [
                'name' => 'BGE-M3 Embeddings',
                'slug' => 'ms-bge-m3-embed',
                'version' => 'v3.0.1',
                'category' => 'embed',
                'owner' => 'Search & RAG Team',
                'context_window' => 8192,
                'proposed_runtime' => 'NVIDIA Triton',
                'description' => 'Multilingual dense/sparse embedding model backing retrieval pipelines.',
                'status' => 'active',
                'endpoint_name' => 'embeddings-prod',
                'endpoint_path' => 'https://api.marblesequence.com/v1/embeddings',
                'env' => 'production',
                'region' => 'us-west-1',
                'latency' => 29,
            ],
            [
                'name' => 'NV-Embed-QA v4',
                'slug' => 'ms-nv-embed-qa-v4',
                'version' => 'v4.0.0',
                'category' => 'embed',
                'owner' => 'Enterprise Search',
                'context_window' => 4096,
                'proposed_runtime' => 'NVIDIA NIM',
                'description' => 'High-precision QA retrieval embedding model staged for benchmark validation.',
                'status' => 'staging',
                'endpoint_name' => 'embeddings-qa-staging',
                'endpoint_path' => 'https://staging.api.marblesequence.com/v1/embeddings/qa',
                'env' => 'staging',
                'region' => 'us-east-1',
                'latency' => 22,
            ],
        ];

        $models = [];
        $endpoints = [];

        foreach ($modelSeeds as $seed) {
            $model = AiModel::updateOrCreate(
                ['slug' => $seed['slug']],
                [
                    'name' => $seed['name'],
                    'version' => $seed['version'],
                    'category' => $seed['category'],
                    'owner' => $seed['owner'],
                    'context_window' => $seed['context_window'],
                    'proposed_runtime' => $seed['proposed_runtime'],
                    'description' => $seed['description'],
                    'status' => $seed['status'],
                    'created_by' => $mlEngineer->id,
                ]
            );
            $models[] = $model;

            $endpoints[] = ApiEndpoint::updateOrCreate(
                ['name' => $seed['endpoint_name']],
                [
                    'url' => $seed['endpoint_path'],
                    'http_method' => 'POST',
                    'ai_model_id' => $model->id,
                    'environment' => $seed['env'],
                    'region' => $seed['region'],
                    'target_latency_ms' => $seed['latency'],
                    'status' => $seed['status'] === 'staging' ? 'degraded' : 'active',
                    'description' => 'Managed gateway route bound to '.$model->slug.' ('.$model->version.').',
                    'created_by' => $mlEngineer->id,
                ]
            );
        }

        $keySeeds = [
            ['name' => 'Checkout Summarization', 'prefix' => 'ms_live_••••9a42', 'seed_secret' => 'seed-key-1', 'owner_name' => 'Billing Platform', 'owner_email' => 'billing-svc@marblesequence.com', 'user_id' => $developer->id, 'env' => 'production', 'rpm' => 1200, 'active' => true, 'desc' => 'Production key for invoice and ticket summaries.'],
            ['name' => 'Reasoning Eval Runner', 'prefix' => 'ms_live_••••3f18', 'seed_secret' => 'seed-key-2', 'owner_name' => 'ML Ops Team', 'owner_email' => 'ml@marblesequence.com', 'user_id' => $mlEngineer->id, 'env' => 'production', 'rpm' => 600, 'active' => true, 'desc' => 'Nightly benchmark evaluation pipeline key.'],
            ['name' => 'IDE Autocomplete Staging', 'prefix' => 'ms_stg_••••7c09', 'seed_secret' => 'seed-key-3', 'owner_name' => 'Liam Carter', 'owner_email' => 'dev@marblesequence.com', 'user_id' => $developer->id, 'env' => 'staging', 'rpm' => 300, 'active' => false, 'desc' => 'Rotated staging credential pending re-issuance.'],
            ['name' => 'RAG Search Indexer', 'prefix' => 'ms_live_••••4b71', 'seed_secret' => 'seed-key-4', 'owner_name' => 'Search & RAG Team', 'owner_email' => 'search@marblesequence.com', 'user_id' => $admin->id, 'env' => 'production', 'rpm' => 2400, 'active' => true, 'desc' => 'Batch document embedding generation worker.'],
            ['name' => 'Vision QA Sandbox', 'prefix' => 'ms_stg_••••2d84', 'seed_secret' => 'seed-key-5', 'owner_name' => 'Document AI Team', 'owner_email' => 'vision@marblesequence.com', 'user_id' => $mlEngineer->id, 'env' => 'staging', 'rpm' => 180, 'active' => true, 'desc' => 'Testing multimodal invoice extraction prompts.'],
            ['name' => 'Enterprise Audit Readout', 'prefix' => 'ms_dev_••••6e33', 'seed_secret' => 'seed-key-6', 'owner_name' => 'Sana Patel', 'owner_email' => 'viewer@marblesequence.com', 'user_id' => $viewer->id, 'env' => 'development', 'rpm' => 120, 'active' => true, 'desc' => 'Low-rate test credential for QA validation checks.'],
        ];

        $keys = [];
        foreach ($keySeeds as $idx => $ks) {
            $keys[] = ApiKey::updateOrCreate(
                ['key_hash' => hash('sha256', 'marblesequence-'.$ks['seed_secret'])],
                [
                    'name' => $ks['name'],
                    'key_prefix' => $ks['prefix'],
                    'owner_name' => $ks['owner_name'],
                    'owner_email' => $ks['owner_email'],
                    'user_id' => $ks['user_id'],
                    'environment' => $ks['env'],
                    'description' => $ks['desc'],
                    'rate_limit_rpm' => $ks['rpm'],
                    'is_active' => $ks['active'],
                    'last_used_at' => Carbon::now()->subHours(2 + $idx * 5),
                    'expires_at' => Carbon::now()->addMonths(6),
                ]
            );
        }

        $configSeeds = [
            ['name' => 'Default Chat Profile', 'model_idx' => 0, 'temp' => 0.20, 'top_p' => 0.90, 'max_tokens' => 2048, 'timeout' => 15000, 'retry' => 2, 'rev' => 4, 'extra' => ['stream' => true, 'presence_penalty' => 0.0]],
            ['name' => 'Strict Reasoning Policy', 'model_idx' => 1, 'temp' => 0.10, 'top_p' => 0.85, 'max_tokens' => 4096, 'timeout' => 30000, 'retry' => 2, 'rev' => 3, 'extra' => ['reasoning_effort' => 'high', 'stream' => false]],
            ['name' => 'Fast Code Completion', 'model_idx' => 2, 'temp' => 0.05, 'top_p' => 0.95, 'max_tokens' => 1024, 'timeout' => 8000, 'retry' => 1, 'rev' => 6, 'extra' => ['stop' => ['\n\n\n'], 'cache_prompt' => true]],
            ['name' => 'Repo FIM Indexing', 'model_idx' => 3, 'temp' => 0.00, 'top_p' => 0.90, 'max_tokens' => 512, 'timeout' => 10000, 'retry' => 1, 'rev' => 2, 'extra' => ['suffix_enabled' => true]],
            ['name' => 'Vision Analysis Balanced', 'model_idx' => 4, 'temp' => 0.30, 'top_p' => 0.90, 'max_tokens' => 1536, 'timeout' => 25000, 'retry' => 2, 'rev' => 1, 'extra' => ['image_detail' => 'high']],
            ['name' => 'Dense Embedding Batch', 'model_idx' => 6, 'temp' => 0.00, 'top_p' => 1.00, 'max_tokens' => 512, 'timeout' => 12000, 'retry' => 3, 'rev' => 5, 'extra' => ['normalize' => true, 'batch_size' => 64]],
        ];

        foreach ($configSeeds as $cs) {
            ModelConfiguration::updateOrCreate(
                ['name' => $cs['name']],
                [
                    'ai_model_id' => $models[$cs['model_idx']]->id,
                    'api_endpoint_id' => $endpoints[$cs['model_idx']]->id,
                    'revision' => $cs['rev'],
                    'temperature' => $cs['temp'],
                    'top_p' => $cs['top_p'],
                    'max_tokens' => $cs['max_tokens'],
                    'timeout_ms' => $cs['timeout'],
                    'retry_attempts' => $cs['retry'],
                    'extra_params' => $cs['extra'],
                    'is_active' => true,
                    'updated_by' => $mlEngineer->id,
                ]
            );
        }

        // Seed 60 deterministic inference request records over the past 14 days
        $statusPool = [200, 200, 200, 200, 200, 200, 200, 200, 200, 429, 400, 200, 200, 500, 200];
        for ($i = 1; $i <= 60; $i++) {
            $uid = sprintf('req_ms_seed_%04d', $i);
            $dayOffset = 13 - (($i * 3) % 14);
            $hourOffset = ($i * 7) % 23;
            $modelIdx = ($i + ($i % 3)) % count($models);
            $status = $statusPool[$i % count($statusPool)];
            $baseLatency = $endpoints[$modelIdx]->target_latency_ms;
            $latency = $baseLatency + (($i * 19) % 85) + ($status >= 400 ? 140 : 0);
            $prompt = 120 + (($i * 37) % 640);
            $completion = $status === 200 ? (80 + (($i * 53) % 520)) : 0;

            InferenceRequest::updateOrCreate(
                ['request_uid' => $uid],
                [
                    'ai_model_id' => $models[$modelIdx]->id,
                    'api_endpoint_id' => $endpoints[$modelIdx]->id,
                    'api_key_id' => $keys[$i % count($keys)]->id,
                    'status_code' => $status,
                    'latency_ms' => $latency,
                    'prompt_tokens' => $prompt,
                    'completion_tokens' => $completion,
                    'total_tokens' => $prompt + $completion,
                    'environment' => $endpoints[$modelIdx]->environment,
                    'requested_at' => Carbon::now()->subDays($dayOffset)->startOfDay()->addHours($hourOffset)->addMinutes(($i * 11) % 59),
                ]
            );
        }

        if (ActivityLog::count() === 0) {
            $logs = [
                [$mlEngineer->id, 'created', 'ai_model', 'ms-llama-3.3-70b-v2', 'Registered Llama 3.3 70B Instruct v2.4.1 in model registry.'],
                [$mlEngineer->id, 'updated', 'model_configuration', 'Default Chat Profile', 'Updated revision to v4 with timeout 15000 ms.'],
                [$developer->id, 'created', 'api_key', 'Checkout Summarization', 'Provisioned production API key ms_live_••••9a42.'],
                [$mlEngineer->id, 'created', 'api_endpoint', 'reasoning-completions-prod', 'Bound endpoint URL to ms-nemotron-49b-v1.'],
                [$admin->id, 'updated', 'api_key', 'IDE Autocomplete Staging', 'Revoked staging key ms_stg_••••7c09 during rotation.'],
                [$mlEngineer->id, 'updated', 'api_endpoint', 'vision-extract-staging', 'Marked endpoint status degraded pending latency check.'],
                [$developer->id, 'logged', 'inference_request', 'req_ms_seed_0060', 'Recorded inference usage entry for QA validation.'],
                [$admin->id, 'created', 'ai_model', 'ms-bge-m3-embed', 'Registered multilingual embeddings model v3.0.1.'],
                [$mlEngineer->id, 'updated', 'model_configuration', 'Fast Code Completion', 'Tuned temperature to 0.05 and enabled prompt cache.'],
                [$admin->id, 'audited', 'system', 'RBAC Policy Check', 'Verified role permissions across 4 active dashboard accounts.'],
            ];

            foreach ($logs as $offset => [$userId, $action, $subjectType, $subjectLabel, $desc]) {
                ActivityLog::create([
                    'user_id' => $userId,
                    'action' => $action,
                    'subject_type' => $subjectType,
                    'subject_label' => $subjectLabel,
                    'description' => $desc,
                    'ip_address' => '127.0.0.1',
                    'created_at' => Carbon::now()->subHours(($offset + 1) * 3),
                    'updated_at' => Carbon::now()->subHours(($offset + 1) * 3),
                ]);
            }
        }

        // Seed active Stripe Sandbox subscription & 3 paid invoices for admin
        $subscription = Subscription::updateOrCreate(
            ['user_id' => $admin->id, 'plan_key' => 'endpoint'],
            [
                'plan_name' => 'Model Endpoint Management',
                'billing_interval' => 'monthly',
                'amount_cents' => 14900,
                'currency' => 'usd',
                'status' => 'active',
                'stripe_customer_id' => 'cus_test_ms_admin',
                'stripe_subscription_id' => 'sub_test_ms_admin',
                'current_period_start' => Carbon::now()->subDays(12),
                'current_period_end' => Carbon::now()->addDays(18),
                'canceled_at' => null,
            ]
        );

        foreach ([
            ['INV-MS-2026-0001', 72],
            ['INV-MS-2026-0002', 42],
            ['INV-MS-2026-0003', 12],
        ] as [$invNumber, $daysAgo]) {
            BillingInvoice::updateOrCreate(
                ['invoice_number' => $invNumber],
                [
                    'user_id' => $admin->id,
                    'subscription_id' => $subscription->id,
                    'stripe_payment_intent_id' => 'pi_test_'.strtolower(str_replace('-', '', $invNumber)),
                    'plan_name' => 'Model Endpoint Management',
                    'billing_interval' => 'monthly',
                    'amount_cents' => 14900,
                    'currency' => 'usd',
                    'status' => 'paid',
                    'payment_method_brand' => 'Visa',
                    'payment_method_last4' => '4242',
                    'paid_at' => Carbon::now()->subDays($daysAgo),
                ]
            );
        }
    }
}
