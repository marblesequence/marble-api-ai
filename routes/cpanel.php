<?php

use App\Http\Controllers\System\CpanelMigrationController;
use Illuminate\Support\Facades\Route;

// Standalone, session-free cPanel migration runner routes.
// Works even on a fresh database before the sessions or users tables exist.
Route::prefix('cpanel')->name('cpanel.')->group(function () {
    Route::get('/migrations', [CpanelMigrationController::class, 'show'])->name('migrations.show');
    Route::post('/migrations/run', [CpanelMigrationController::class, 'run'])->name('migrations.run');
    Route::post('/migrations/seed', [CpanelMigrationController::class, 'seed'])->name('migrations.seed');
    Route::post('/migrations/cache-clear', [CpanelMigrationController::class, 'clearCache'])->name('migrations.cache-clear');
});
