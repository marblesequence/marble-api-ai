<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\AiModel;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ModelRegistryController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $category = $request->query('category', '');
        $status = $request->query('status', '');

        $models = AiModel::withCount(['endpoints', 'inferenceRequests'])
            ->when($search !== '', function ($q) use ($search) {
                $like = '%'.$search.'%';
                $q->where(function ($sub) use ($like) {
                    $sub->where('name', 'like', $like)
                        ->orWhere('slug', 'like', $like)
                        ->orWhere('owner', 'like', $like)
                        ->orWhere('version', 'like', $like);
                });
            })
            ->when($category !== '', fn ($q) => $q->where('category', $category))
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('dashboard.models.index', compact('models', 'search', 'category', 'status'));
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()->canManageModels(), 403, 'You do not have permission to register models.');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:140'],
            'slug' => ['required', 'string', 'max:140', 'alpha_dash', 'unique:ai_models,slug'],
            'version' => ['required', 'string', 'max:40'],
            'category' => ['required', Rule::in(['llm', 'code', 'vision', 'embed'])],
            'owner' => ['required', 'string', 'max:120'],
            'context_window' => ['required', 'integer', 'min:512', 'max:2000000'],
            'proposed_runtime' => ['nullable', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1500'],
            'status' => ['required', Rule::in(['active', 'staging', 'deprecated'])],
        ]);

        $validated['created_by'] = $request->user()->id;
        $model = AiModel::create($validated);

        ActivityLogger::record('created', 'ai_model', $model->slug, 'Registered model '.$model->name.' ('.$model->version.').');

        return redirect()->route('dashboard.models.index')->with('status', 'Model "'.$model->slug.'" registered successfully.');
    }

    public function update(Request $request, AiModel $model): RedirectResponse
    {
        abort_unless($request->user()->canManageModels(), 403, 'You do not have permission to update models.');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:140'],
            'slug' => ['required', 'string', 'max:140', 'alpha_dash', Rule::unique('ai_models', 'slug')->ignore($model->id)],
            'version' => ['required', 'string', 'max:40'],
            'category' => ['required', Rule::in(['llm', 'code', 'vision', 'embed'])],
            'owner' => ['required', 'string', 'max:120'],
            'context_window' => ['required', 'integer', 'min:512', 'max:2000000'],
            'proposed_runtime' => ['nullable', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1500'],
            'status' => ['required', Rule::in(['active', 'staging', 'deprecated'])],
        ]);

        $model->update($validated);

        ActivityLogger::record('updated', 'ai_model', $model->slug, 'Updated model metadata to version '.$model->version.'.');

        return redirect()->route('dashboard.models.index')->with('status', 'Model "'.$model->slug.'" updated.');
    }

    public function destroy(Request $request, AiModel $model): RedirectResponse
    {
        abort_unless($request->user()->canDeleteRecords(), 403, 'Only administrators can delete registered models.');

        $slug = $model->slug;
        $model->delete();

        ActivityLogger::record('deleted', 'ai_model', $slug, 'Removed model from registry.');

        return redirect()->route('dashboard.models.index')->with('status', 'Model "'.$slug.'" removed.');
    }
}
