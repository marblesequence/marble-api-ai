<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\ApiKey;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ApiKeyController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $environment = $request->query('environment', '');
        $status = $request->query('status', '');

        $keys = ApiKey::withCount('inferenceRequests')
            ->when($search !== '', function ($q) use ($search) {
                $like = '%'.$search.'%';
                $q->where(function ($sub) use ($like) {
                    $sub->where('name', 'like', $like)
                        ->orWhere('owner_name', 'like', $like)
                        ->orWhere('owner_email', 'like', $like)
                        ->orWhere('key_prefix', 'like', $like);
                });
            })
            ->when($environment !== '', fn ($q) => $q->where('environment', $environment))
            ->when($status === 'active', fn ($q) => $q->where('is_active', true))
            ->when($status === 'revoked', fn ($q) => $q->where('is_active', false))
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('dashboard.keys.index', compact('keys', 'search', 'environment', 'status'));
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()->canManageKeys(), 403, 'You do not have permission to create API keys.');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:140'],
            'owner_name' => ['required', 'string', 'max:120'],
            'owner_email' => ['required', 'email', 'max:160'],
            'environment' => ['required', Rule::in(['production', 'staging', 'development'])],
            'rate_limit_rpm' => ['required', 'integer', 'min:10', 'max:100000'],
            'expires_at' => ['nullable', 'date'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $envPrefix = match ($validated['environment']) {
            'production' => 'ms_live_',
            'staging' => 'ms_stg_',
            default => 'ms_dev_',
        };

        $plainToken = $envPrefix.Str::random(28);
        $maskedPrefix = $envPrefix.'••••'.substr($plainToken, -4);

        $key = ApiKey::create([
            'name' => $validated['name'],
            'key_prefix' => $maskedPrefix,
            'key_hash' => hash('sha256', $plainToken),
            'owner_name' => $validated['owner_name'],
            'owner_email' => $validated['owner_email'],
            'user_id' => $request->user()->id,
            'environment' => $validated['environment'],
            'rate_limit_rpm' => $validated['rate_limit_rpm'],
            'expires_at' => $validated['expires_at'] ?? null,
            'description' => $validated['description'] ?? null,
            'is_active' => true,
        ]);

        ActivityLogger::record('created', 'api_key', $key->name, 'Provisioned API key '.$maskedPrefix.' for '.$key->owner_email.'.');

        return redirect()
            ->route('dashboard.keys.index')
            ->with('status', 'API key "'.$key->name.'" issued.')
            ->with('new_api_key', $plainToken);
    }

    public function update(Request $request, ApiKey $apiKey): RedirectResponse
    {
        abort_unless($request->user()->canManageKeys(), 403, 'You do not have permission to update API keys.');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:140'],
            'owner_name' => ['required', 'string', 'max:120'],
            'owner_email' => ['required', 'email', 'max:160'],
            'environment' => ['required', Rule::in(['production', 'staging', 'development'])],
            'rate_limit_rpm' => ['required', 'integer', 'min:10', 'max:100000'],
            'expires_at' => ['nullable', 'date'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $apiKey->update($validated);

        ActivityLogger::record('updated', 'api_key', $apiKey->name, 'Updated metadata for API key '.$apiKey->key_prefix.'.');

        return redirect()->route('dashboard.keys.index')->with('status', 'API key "'.$apiKey->name.'" updated.');
    }

    public function toggle(Request $request, ApiKey $apiKey): RedirectResponse
    {
        abort_unless($request->user()->canManageKeys(), 403, 'You do not have permission to change API key status.');

        $apiKey->update(['is_active' => ! $apiKey->is_active]);
        $state = $apiKey->is_active ? 'activated' : 'revoked';

        ActivityLogger::record('updated', 'api_key', $apiKey->name, 'API key '.$apiKey->key_prefix.' '.$state.'.');

        return redirect()->route('dashboard.keys.index')->with('status', 'API key "'.$apiKey->name.'" '.$state.'.');
    }

    public function destroy(Request $request, ApiKey $apiKey): RedirectResponse
    {
        abort_unless($request->user()->canDeleteKey($apiKey), 403, 'You do not have permission to delete this API key.');

        $name = $apiKey->name;
        $prefix = $apiKey->key_prefix;
        $apiKey->delete();

        ActivityLogger::record('deleted', 'api_key', $name, 'Deleted API key record '.$prefix.'.');

        return redirect()->route('dashboard.keys.index')->with('status', 'API key "'.$name.'" deleted.');
    }
}
