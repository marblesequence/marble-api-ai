<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\AiModel;
use App\Models\ApiEndpoint;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ApiEndpointController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $environment = $request->query('environment', '');
        $status = $request->query('status', '');

        $endpoints = ApiEndpoint::with('model')
            ->withCount('inferenceRequests')
            ->when($search !== '', function ($q) use ($search) {
                $like = '%'.$search.'%';
                $q->where(function ($sub) use ($like) {
                    $sub->where('name', 'like', $like)
                        ->orWhere('url', 'like', $like)
                        ->orWhere('region', 'like', $like);
                });
            })
            ->when($environment !== '', fn ($q) => $q->where('environment', $environment))
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        $models = AiModel::orderBy('name')->get(['id', 'name', 'slug', 'version']);

        return view('dashboard.endpoints.index', compact('endpoints', 'models', 'search', 'environment', 'status'));
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()->canManageEndpoints(), 403, 'You do not have permission to create API endpoints.');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:140'],
            'url' => ['required', 'url:http,https', 'max:255'],
            'http_method' => ['required', Rule::in(['POST', 'GET', 'PUT'])],
            'ai_model_id' => ['required', 'exists:ai_models,id'],
            'environment' => ['required', Rule::in(['production', 'staging', 'development'])],
            'region' => ['required', 'string', 'max:60'],
            'target_latency_ms' => ['required', 'integer', 'min:10', 'max:60000'],
            'status' => ['required', Rule::in(['active', 'degraded', 'inactive'])],
            'description' => ['nullable', 'string', 'max:1500'],
        ]);

        $validated['created_by'] = $request->user()->id;
        $endpoint = ApiEndpoint::create($validated);

        ActivityLogger::record('created', 'api_endpoint', $endpoint->name, 'Created endpoint '.$endpoint->url.'.');

        return redirect()->route('dashboard.endpoints.index')->with('status', 'Endpoint "'.$endpoint->name.'" created.');
    }

    public function update(Request $request, ApiEndpoint $endpoint): RedirectResponse
    {
        abort_unless($request->user()->canManageEndpoints(), 403, 'You do not have permission to update API endpoints.');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:140'],
            'url' => ['required', 'url:http,https', 'max:255'],
            'http_method' => ['required', Rule::in(['POST', 'GET', 'PUT'])],
            'ai_model_id' => ['required', 'exists:ai_models,id'],
            'environment' => ['required', Rule::in(['production', 'staging', 'development'])],
            'region' => ['required', 'string', 'max:60'],
            'target_latency_ms' => ['required', 'integer', 'min:10', 'max:60000'],
            'status' => ['required', Rule::in(['active', 'degraded', 'inactive'])],
            'description' => ['nullable', 'string', 'max:1500'],
        ]);

        $endpoint->update($validated);

        ActivityLogger::record('updated', 'api_endpoint', $endpoint->name, 'Updated endpoint status to '.$endpoint->status.'.');

        return redirect()->route('dashboard.endpoints.index')->with('status', 'Endpoint "'.$endpoint->name.'" updated.');
    }

    public function destroy(Request $request, ApiEndpoint $endpoint): RedirectResponse
    {
        abort_unless($request->user()->canDeleteRecords(), 403, 'Only administrators can delete API endpoints.');

        $name = $endpoint->name;
        $endpoint->delete();

        ActivityLogger::record('deleted', 'api_endpoint', $name, 'Deleted API endpoint configuration.');

        return redirect()->route('dashboard.endpoints.index')->with('status', 'Endpoint "'.$name.'" deleted.');
    }
}
