<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\AiModel;
use App\Models\ApiEndpoint;
use App\Models\ApiKey;
use App\Models\InferenceRequest;
use App\Models\ModelConfiguration;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class OverviewController extends Controller
{
    public function index(): View
    {
        $totalModels = AiModel::count();
        $activeModels = AiModel::where('status', 'active')->count();
        $totalEndpoints = ApiEndpoint::count();
        $activeEndpoints = ApiEndpoint::where('status', 'active')->count();
        $totalKeys = ApiKey::count();
        $activeKeys = ApiKey::where('is_active', true)->count();
        $totalConfigs = ModelConfiguration::count();

        $totalRequests = InferenceRequest::count();
        $successfulRequests = InferenceRequest::whereBetween('status_code', [200, 299])->count();
        $successRate = $totalRequests > 0 ? round(($successfulRequests / $totalRequests) * 100, 1) : 100.0;
        $avgLatency = (int) round(InferenceRequest::avg('latency_ms') ?? 0);
        $totalTokens = (int) InferenceRequest::sum('total_tokens');

        // SQLite & MySQL safe 14-day daily volume grouping via PHP/Carbon
        $startDate = Carbon::now()->subDays(13)->startOfDay();
        $recentSeries = InferenceRequest::where('requested_at', '>=', $startDate)
            ->get(['requested_at', 'status_code'])
            ->groupBy(fn (InferenceRequest $req) => $req->requested_at->format('Y-m-d'));

        $dailyChart = [];
        for ($d = 13; $d >= 0; $d--) {
            $day = Carbon::now()->subDays($d);
            $key = $day->format('Y-m-d');
            $group = $recentSeries->get($key, collect());
            $dailyChart[] = [
                'date' => $day->format('M j'),
                'count' => $group->count(),
                'ok' => $group->filter(fn ($r) => $r->status_code >= 200 && $r->status_code < 300)->count(),
                'err' => $group->filter(fn ($r) => $r->status_code >= 400)->count(),
            ];
        }
        $maxDaily = max(1, ...array_column($dailyChart, 'count'));

        $modelUsage = AiModel::withCount('inferenceRequests')
            ->orderByDesc('inference_requests_count')
            ->limit(6)
            ->get();

        $endpointBreakdown = ApiEndpoint::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->all();

        $recentRequests = InferenceRequest::with(['model', 'endpoint'])
            ->orderByDesc('requested_at')
            ->limit(8)
            ->get();

        $recentActivity = ActivityLog::with('user')
            ->latest()
            ->limit(8)
            ->get();

        return view('dashboard.index', [
            'kpis' => [
                'total_models' => $totalModels,
                'active_models' => $activeModels,
                'total_endpoints' => $totalEndpoints,
                'active_endpoints' => $activeEndpoints,
                'total_keys' => $totalKeys,
                'active_keys' => $activeKeys,
                'total_configs' => $totalConfigs,
                'total_requests' => $totalRequests,
                'success_rate' => $successRate,
                'avg_latency' => $avgLatency,
                'total_tokens' => $totalTokens,
            ],
            'dailyChart' => $dailyChart,
            'maxDaily' => $maxDaily,
            'modelUsage' => $modelUsage,
            'endpointBreakdown' => $endpointBreakdown,
            'recentRequests' => $recentRequests,
            'recentActivity' => $recentActivity,
        ]);
    }

    public function search(Request $request): JsonResponse|View
    {
        $query = trim((string) $request->query('q', ''));
        $like = '%'.$query.'%';

        $models = $query !== ''
            ? AiModel::where('name', 'like', $like)
                ->orWhere('slug', 'like', $like)
                ->orWhere('owner', 'like', $like)
                ->limit(15)->get()
            : collect();

        $endpoints = $query !== ''
            ? ApiEndpoint::with('model')
                ->where('name', 'like', $like)
                ->orWhere('url', 'like', $like)
                ->orWhere('region', 'like', $like)
                ->limit(15)->get()
            : collect();

        $keys = $query !== ''
            ? ApiKey::where('name', 'like', $like)
                ->orWhere('key_prefix', 'like', $like)
                ->orWhere('owner_name', 'like', $like)
                ->orWhere('owner_email', 'like', $like)
                ->limit(15)->get()
            : collect();

        $configs = $query !== ''
            ? ModelConfiguration::with('model')
                ->where('name', 'like', $like)
                ->orWhere('notes', 'like', $like)
                ->limit(15)->get()
            : collect();

        $requests = $query !== ''
            ? InferenceRequest::with('model')
                ->where('request_uid', 'like', $like)
                ->orderByDesc('requested_at')
                ->limit(15)->get()
            : collect();

        if ($request->expectsJson()) {
            return response()->json([
                'q' => $query,
                'total' => $models->count() + $endpoints->count() + $keys->count() + $configs->count() + $requests->count(),
                'models' => $models->take(4)->map(fn ($m) => [
                    'title' => $m->name,
                    'meta' => $m->slug,
                    'url' => route('dashboard.models.index', ['search' => $m->slug]),
                ])->values(),
                'endpoints' => $endpoints->take(4)->map(fn ($e) => [
                    'title' => $e->name,
                    'meta' => $e->region,
                    'url' => route('dashboard.endpoints.index', ['search' => $e->name]),
                ])->values(),
                'keys' => $keys->take(4)->map(fn ($k) => [
                    'title' => $k->name,
                    'meta' => $k->key_prefix,
                    'url' => route('dashboard.keys.index', ['search' => $k->name]),
                ])->values(),
                'configs' => $configs->take(4)->map(fn ($c) => [
                    'title' => $c->name,
                    'meta' => 'Rev '.$c->revision,
                    'url' => route('dashboard.configs.index', ['search' => $c->name]),
                ])->values(),
                'requests' => $requests->take(4)->map(fn ($r) => [
                    'title' => $r->request_uid,
                    'meta' => (string) $r->status_code,
                    'url' => route('dashboard.requests.index', ['search' => $r->request_uid]),
                ])->values(),
            ]);
        }

        return view('dashboard.search', [
            'q' => $query,
            'models' => $models,
            'endpoints' => $endpoints,
            'keys' => $keys,
            'configs' => $configs,
            'requests' => $requests,
        ]);
    }
}
