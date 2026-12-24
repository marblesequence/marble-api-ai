<?php

namespace App\Http\Controllers\System;

use App\Http\Controllers\Controller;
use App\Support\ActivityLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class MigrationManagerController extends Controller
{
    public function autoDeploy(Request $request): JsonResponse|View
    {
        $configuredToken = (string) config('services.deploy.migrate_token', '');
        $providedToken = (string) $request->query('token', '');
        $authorizedByToken = $configuredToken !== '' && $providedToken !== '' && hash_equals($configuredToken, $providedToken);
        $authorizedByAdmin = auth()->check() && auth()->user()->isAdmin();

        abort_unless($authorizedByToken || $authorizedByAdmin, 403, 'Valid deployment token or Administrator login is required.');

        Artisan::call('migrate', ['--force' => true]);
        $output = trim(Artisan::output());

        if (Schema::hasTable('activity_logs')) {
            ActivityLogger::record('migrated', 'system', 'deploy/migrate', $output !== '' ? $output : 'Migrations verified.');
        }

        $inspection = $this->inspectMigrations();

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'ok',
                'output' => $output,
                'summary' => $inspection['summary'],
                'migrations' => $inspection['migrations'],
            ]);
        }

        return view('system.migrations', [
            'output' => $output,
            'migrations' => $inspection['migrations'],
            'summary' => $inspection['summary'],
            'deployUrl' => route('deploy.migrate', ['token' => $configuredToken]),
            'isAdmin' => $authorizedByAdmin,
        ]);
    }

    public function index(Request $request): View
    {
        abort_unless($request->user()->isAdmin(), 403, 'Only administrators can access database migrations.');

        $inspection = $this->inspectMigrations();

        return view('dashboard.migrations.index', [
            'migrations' => $inspection['migrations'],
            'summary' => $inspection['summary'],
            'deployUrl' => route('deploy.migrate', ['token' => config('services.deploy.migrate_token')]),
            'lastOutput' => session('migration_output'),
        ]);
    }

    public function run(Request $request): RedirectResponse
    {
        abort_unless($request->user()->isAdmin(), 403);

        Artisan::call('migrate', ['--force' => true]);
        $output = trim(Artisan::output());

        if (Schema::hasTable('activity_logs')) {
            ActivityLogger::record('migrated', 'system', 'database:migrate', $output !== '' ? $output : 'No pending migrations.');
        }

        return redirect()
            ->route('dashboard.migrations.index')
            ->with('status', 'Migrations executed.')
            ->with('migration_output', $output ?: 'Nothing to migrate.');
    }

    public function seed(Request $request): RedirectResponse
    {
        abort_unless($request->user()->isAdmin(), 403);

        Artisan::call('db:seed', ['--class' => 'MarbleSequenceSeeder', '--force' => true]);
        $output = trim(Artisan::output());

        if (Schema::hasTable('activity_logs')) {
            ActivityLogger::record('seeded', 'system', 'MarbleSequenceSeeder', 'Executed idempotent database seeding.');
        }

        return redirect()
            ->route('dashboard.migrations.index')
            ->with('status', 'Database seeder executed.')
            ->with('migration_output', $output ?: 'Seeding complete.');
    }

    public function clearCache(Request $request): RedirectResponse
    {
        abort_unless($request->user()->isAdmin(), 403);

        Artisan::call('optimize:clear');
        $output = trim(Artisan::output());

        return redirect()
            ->route('dashboard.migrations.index')
            ->with('status', 'Application caches cleared.')
            ->with('migration_output', $output ?: 'Caches cleared.');
    }

    public function rollback(Request $request): RedirectResponse
    {
        abort_unless($request->user()->isAdmin(), 403);

        Artisan::call('migrate:rollback', ['--step' => 1, '--force' => true]);
        $output = trim(Artisan::output());

        return redirect()
            ->route('dashboard.migrations.index')
            ->with('status', 'Rolled back the most recent migration batch step.')
            ->with('migration_output', $output ?: 'Nothing to rollback.');
    }

    private function inspectMigrations(): array
    {
        $files = File::glob(database_path('migrations/*.php')) ?: [];
        sort($files);

        $ranMap = Schema::hasTable('migrations')
            ? DB::table('migrations')->pluck('batch', 'migration')->all()
            : [];

        $migrations = [];
        $ranCount = 0;
        $latestBatch = 0;

        foreach ($files as $file) {
            $name = basename($file, '.php');
            $ran = array_key_exists($name, $ranMap);
            $batch = $ran ? (int) $ranMap[$name] : null;
            if ($ran) {
                $ranCount++;
                $latestBatch = max($latestBatch, (int) $batch);
            }
            $migrations[] = [
                'name' => $name,
                'ran' => $ran,
                'batch' => $batch,
            ];
        }

        return [
            'migrations' => $migrations,
            'summary' => [
                'total' => count($migrations),
                'ran' => $ranCount,
                'pending' => count($migrations) - $ranCount,
                'latest_batch' => $latestBatch,
            ],
        ];
    }
}
