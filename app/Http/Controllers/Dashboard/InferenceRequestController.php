<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\AiModel;
use App\Models\ApiEndpoint;
use App\Models\ApiKey;
use App\Models\InferenceRequest;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class InferenceRequestController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $modelId = $request->query('model_id', '');
        $statusCode = $request->query('status_code', '');
        $environment = $request->query('environment', '');

        $baseQuery = InferenceRequest::with(['model', 'endpoint', 'apiKey'])
            ->when($search !== '', fn ($q) => $q->where('request_uid', 'like', '%'.$search.'%'))
            ->when($modelId !== '', fn ($q) => $q->where('ai_model_id', $modelId))
            ->when($statusCode !== '', fn ($q) => $q->where('status_code', (int) $statusCode))
            ->when($environment !== '', fn ($q) => $q->where('environment', $environment));

        $summary = [
            'count' => (clone $baseQuery)->count(),
            'avg_latency' => (int) round((clone $baseQuery)->avg('latency_ms') ?? 0),
            'total_tokens' => (int) (clone $baseQuery)->sum('total_tokens'),
            'ok_count' => (clone $baseQuery)->whereBetween('status_code', [200, 299])->count(),
        ];

        $requests = $baseQuery
            ->orderByDesc('requested_at')
            ->paginate(12)
            ->withQueryString();

        $models = AiModel::orderBy('name')->get(['id', 'name', 'slug']);
        $endpoints = ApiEndpoint::orderBy('name')->get(['id', 'name', 'ai_model_id']);
        $keys = ApiKey::orderBy('name')->get(['id', 'name', 'key_prefix']);

        return view('dashboard.requests.index', compact(
            'requests',
            'summary',
            'models',
            'endpoints',
            'keys',
            'search',
            'modelId',
            'statusCode',
            'environment'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()->canLogRequests(), 403, 'Viewers cannot record inference requests.');

        $validated = $request->validate([
            'ai_model_id' => ['required', 'exists:ai_models,id'],
            'api_endpoint_id' => ['nullable', 'exists:api_endpoints,id'],
            'api_key_id' => ['nullable', 'exists:api_keys,id'],
            'status_code' => ['required', Rule::in([200, 201, 400, 401, 429, 500, 503])],
            'latency_ms' => ['required', 'integer', 'min:1', 'max:120000'],
            'prompt_tokens' => ['required', 'integer', 'min:0', 'max:1000000'],
            'completion_tokens' => ['required', 'integer', 'min:0', 'max:1000000'],
            'environment' => ['required', Rule::in(['production', 'staging', 'development'])],
        ]);

        $uid = 'req_ms_'.strtolower(Str::random(12));
        $totalTokens = (int) $validated['prompt_tokens'] + (int) $validated['completion_tokens'];

        $record = InferenceRequest::create([
            'request_uid' => $uid,
            'ai_model_id' => $validated['ai_model_id'],
            'api_endpoint_id' => ! empty($validated['api_endpoint_id']) ? $validated['api_endpoint_id'] : null,
            'api_key_id' => ! empty($validated['api_key_id']) ? $validated['api_key_id'] : null,
            'status_code' => $validated['status_code'],
            'latency_ms' => $validated['latency_ms'],
            'prompt_tokens' => $validated['prompt_tokens'],
            'completion_tokens' => $validated['completion_tokens'],
            'total_tokens' => $totalTokens,
            'environment' => $validated['environment'],
            'requested_at' => now(),
        ]);

        if ($record->api_key_id) {
            ApiKey::where('id', $record->api_key_id)->update(['last_used_at' => now()]);
        }

        ActivityLogger::record('logged', 'inference_request', $uid, 'Recorded status '.$record->status_code.' ('.$totalTokens.' tokens, '.$record->latency_ms.' ms).');

        return redirect()->route('dashboard.requests.index')->with('status', 'Inference request '.$uid.' logged.');
    }

    public function export(Request $request): StreamedResponse
    {
        $modelId = $request->query('model_id', '');
        $statusCode = $request->query('status_code', '');
        $environment = $request->query('environment', '');

        $query = InferenceRequest::with(['model', 'endpoint', 'apiKey'])
            ->when($modelId !== '', fn ($q) => $q->where('ai_model_id', $modelId))
            ->when($statusCode !== '', fn ($q) => $q->where('status_code', (int) $statusCode))
            ->when($environment !== '', fn ($q) => $q->where('environment', $environment))
            ->orderByDesc('requested_at');

        return response()->streamDownload(function () use ($query) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'Request UID',
                'Model Slug',
                'Endpoint',
                'API Key Prefix',
                'Environment',
                'Status Code',
                'Latency (ms)',
                'Prompt Tokens',
                'Completion Tokens',
                'Total Tokens',
                'Requested At (UTC)',
            ]);

            $query->chunk(200, function ($rows) use ($handle) {
                foreach ($rows as $row) {
                    fputcsv($handle, [
                        $row->request_uid,
                        $row->model?->slug ?? '',
                        $row->endpoint?->name ?? '',
                        $row->apiKey?->key_prefix ?? '',
                        $row->environment,
                        $row->status_code,
                        $row->latency_ms,
                        $row->prompt_tokens,
                        $row->completion_tokens,
                        $row->total_tokens,
                        $row->requested_at?->toIso8601String() ?? '',
                    ]);
                }
            });

            fclose($handle);
        }, 'marblesequence-inference-requests.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function destroy(Request $request, InferenceRequest $inferenceRequest): RedirectResponse
    {
        abort_unless($request->user()->canDeleteRecords(), 403, 'Only administrators can delete request records.');

        $uid = $inferenceRequest->request_uid;
        $inferenceRequest->delete();

        ActivityLogger::record('deleted', 'inference_request', $uid, 'Deleted inference request record.');

        return redirect()->route('dashboard.requests.index')->with('status', 'Request record '.$uid.' deleted.');
    }
}
