<?php

namespace App\Http\Controllers\System;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class CpanelMigrationController extends Controller
{
    public function show(Request $request): View
    {
        $providedToken = (string) $request->query('token', '');
        $unlocked = $this->isAuthorized($request);

        return view('cpanel.migrations', [
            'unlocked' => $unlocked,
            'token' => $unlocked ? $providedToken : '',
            'tokenError' => ! $unlocked && $providedToken !== '' ? 'Invalid deployment token. Check DEPLOY_MIGRATE_TOKEN in your .env file.' : null,
            'inspection' => $unlocked ? $this->inspectDatabase() : null,
            'output' => null,
            'statusMessage' => null,
            'isError' => false,
        ]);
    }

    public function run(Request $request): View
    {
        abort_unless($this->isAuthorized($request), 403, 'Invalid deployment token.');

        return $this->executeArtisan($request, 'migrate', ['--force' => true], 'Database migrations executed.');
    }

    public function seed(Request $request): View
    {
        abort_unless($this->isAuthorized($request), 403, 'Invalid deployment token.');

        return $this->executeArtisan(
            $request,
            'db:seed',
            ['--class' => 'MarbleSequenceSeeder', '--force' => true],
            'MarbleSequenceSeeder executed.'
        );
    }

    public function clearCache(Request $request): View
    {
        abort_unless($this->isAuthorized($request), 403, 'Invalid deployment token.');

        return $this->executeArtisan($request, 'optimize:clear', [], 'Application caches cleared.');
    }

    private function executeArtisan(Request $request, string $command, array $params, string $successLabel): View
    {
        $token = (string) $request->input('token', $request->query('token', ''));
        $isError = false;

        try {
            $exitCode = Artisan::call($command, $params);
            $output = trim(Artisan::output());
            if ($output === '') {
                $output = 'Command completed (no additional output).';
            }
            if ($exitCode !== 0) {
                $isError = true;
                $statusMessage = "Command exited with code {$exitCode}.";
            } else {
                $statusMessage = $successLabel;
            }
        } catch (\Throwable $e) {
            $isError = true;
            $statusMessage = 'Command failed.';
            $output = $e->getMessage();
        }

        return view('cpanel.migrations', [
            'unlocked' => true,
            'token' => $token,
            'tokenError' => null,
            'inspection' => $this->inspectDatabase(),
            'output' => $output,
            'statusMessage' => $statusMessage,
            'isError' => $isError,
        ]);
    }

    private function isAuthorized(Request $request): bool
    {
        $configured = (string) config('services.deploy.migrate_token', '');
        $provided = (string) $request->input('token', $request->query('token', ''));

        return $configured !== '' && $provided !== '' && hash_equals($configured, $provided);
    }

    private function inspectDatabase(): array
    {
        $defaultConnection = (string) config('database.default');
        $connConfig = (array) config("database.connections.{$defaultConnection}", []);
        $connected = false;
        $error = null;
        $migrations = [];
        $ranCount = 0;
        $latestBatch = 0;

        $files = File::glob(database_path('migrations/*.php')) ?: [];
        sort($files);

        try {
            DB::connection()->getPdo();
            $connected = true;

            $ranMap = Schema::hasTable('migrations')
                ? DB::table('migrations')->pluck('batch', 'migration')->all()
                : [];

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
        } catch (\Throwable $e) {
            $error = $e->getMessage();
            foreach ($files as $file) {
                $migrations[] = [
                    'name' => basename($file, '.php'),
                    'ran' => false,
                    'batch' => null,
                ];
            }
        }

        return [
            'connected' => $connected,
            'driver' => $connConfig['driver'] ?? $defaultConnection,
            'host' => $connConfig['host'] ?? 'local',
            'database' => $connConfig['database'] ?? 'unknown',
            'error' => $error,
            'migrations' => $migrations,
            'summary' => [
                'total' => count($files),
                'ran' => $ranCount,
                'pending' => count($files) - $ranCount,
                'latest_batch' => $latestBatch,
            ],
        ];
    }
}
