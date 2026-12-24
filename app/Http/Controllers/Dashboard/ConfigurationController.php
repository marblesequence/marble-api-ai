<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\AiModel;
use App\Models\ApiEndpoint;
use App\Models\ModelConfiguration;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ConfigurationController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $modelId = $request->query('model_id', '');

        $configs = ModelConfiguration::with(['model', 'endpoint', 'updater'])
            ->when($search !== '', fn ($q) => $q->where('name', 'like', '%'.$search.'%'))
            ->when($modelId !== '', fn ($q) => $q->where('ai_model_id', $modelId))
            ->orderByDesc('updated_at')
            ->paginate(10)
            ->withQueryString();

        $models = AiModel::orderBy('name')->get(['id', 'name', 'slug']);
        $endpoints = ApiEndpoint::orderBy('name')->get(['id', 'name', 'ai_model_id']);

        return view('dashboard.configs.index', compact('configs', 'models', 'endpoints', 'search', 'modelId'));
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()->canManageConfigs(), 403, 'You do not have permission to create configurations.');

        $validated = $this->validateConfig($request);
        $validated['revision'] = 1;
        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['updated_by'] = $request->user()->id;

        $config = ModelConfiguration::create($validated);

        ActivityLogger::record('created', 'model_configuration', $config->name, 'Created configuration revision v1.');

        return redirect()->route('dashboard.configs.index')->with('status', 'Configuration "'.$config->name.'" saved.');
    }

    public function update(Request $request, ModelConfiguration $configuration): RedirectResponse
    {
        abort_unless($request->user()->canManageConfigs(), 403, 'You do not have permission to update configurations.');

        $validated = $this->validateConfig($request);
        $validated['revision'] = $configuration->revision + 1;
        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['updated_by'] = $request->user()->id;

        $configuration->update($validated);

        ActivityLogger::record('updated', 'model_configuration', $configuration->name, 'Incremented configuration to revision v'.$configuration->revision.'.');

        return redirect()->route('dashboard.configs.index')->with('status', 'Configuration "'.$configuration->name.'" updated to v'.$configuration->revision.'.');
    }

    public function destroy(Request $request, ModelConfiguration $configuration): RedirectResponse
    {
        abort_unless($request->user()->canDeleteRecords(), 403, 'Only administrators can delete configurations.');

        $name = $configuration->name;
        $configuration->delete();

        ActivityLogger::record('deleted', 'model_configuration', $name, 'Removed model configuration record.');

        return redirect()->route('dashboard.configs.index')->with('status', 'Configuration "'.$name.'" deleted.');
    }

    private function validateConfig(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:140'],
            'ai_model_id' => ['required', 'exists:ai_models,id'],
            'api_endpoint_id' => ['nullable', 'exists:api_endpoints,id'],
            'temperature' => ['required', 'numeric', 'min:0', 'max:2'],
            'top_p' => ['required', 'numeric', 'min:0', 'max:1'],
            'max_tokens' => ['required', 'integer', 'min:64', 'max:128000'],
            'timeout_ms' => ['required', 'integer', 'min:500', 'max:120000'],
            'retry_attempts' => ['required', 'integer', 'min:0', 'max:5'],
            'extra_params_json' => ['nullable', 'string', 'max:4000'],
        ]);

        $extra = null;
        $rawJson = trim((string) ($validated['extra_params_json'] ?? ''));
        if ($rawJson !== '') {
            $decoded = json_decode($rawJson, true);
            if (json_last_error() !== JSON_ERROR_NONE || ! is_array($decoded)) {
                throw ValidationException::withMessages([
                    'extra_params_json' => 'Additional parameters must be valid JSON object syntax.',
                ]);
            }
            $extra = $decoded;
        }

        unset($validated['extra_params_json']);
        $validated['extra_params'] = $extra;
        $validated['api_endpoint_id'] = ! empty($validated['api_endpoint_id']) ? $validated['api_endpoint_id'] : null;

        return $validated;
    }
}
