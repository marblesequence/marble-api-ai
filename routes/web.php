<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Dashboard\ActivityController;
use App\Http\Controllers\Dashboard\ApiEndpointController;
use App\Http\Controllers\Dashboard\ApiKeyController;
use App\Http\Controllers\Dashboard\BillingController;
use App\Http\Controllers\Dashboard\ConfigurationController;
use App\Http\Controllers\Dashboard\InferenceRequestController;
use App\Http\Controllers\Dashboard\ModelRegistryController;
use App\Http\Controllers\Dashboard\OverviewController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\PublicCheckoutController;
use App\Http\Controllers\StripeWebhookController;
use App\Http\Controllers\System\MigrationManagerController;
use Illuminate\Support\Facades\Route;

// Public product landing website
Route::controller(LandingController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/marble-x1', 'product')->name('product');
    Route::redirect('/gateway', '/marble-x1', 301);
    Route::redirect('/product', '/marble-x1', 301);
    Route::get('/platform', 'platform')->name('platform');
    Route::redirect('/nvidia-architecture', '/marble-x1', 301)->name('nvidia');
    Route::get('/workflows', 'workflows')->name('workflows');
    Route::get('/pricing', 'pricing')->name('pricing');
    Route::get('/company', 'company')->name('company');
    Route::get('/contact', 'contact')->name('contact');
    Route::post('/contact', 'submitContact')->name('contact.submit');
    Route::post('/newsletter', 'subscribeNewsletter')->name('newsletter.subscribe');
    Route::get('/privacy', 'privacy')->name('privacy');
    Route::get('/terms', 'terms')->name('terms');
    Route::get('/sitemap.xml', 'sitemap')->name('sitemap');
});

// Public Stripe Sandbox Checkout (from Pricing section)
Route::controller(PublicCheckoutController::class)->prefix('pricing/checkout')->name('pricing.checkout')->group(function () {
    Route::get('/{plan}', 'show');
    Route::post('/{plan}', 'process')->name('.process');
    Route::get('/{plan}/success', 'success')->name('.success');
});

// Stripe webhook (CSRF-excluded in bootstrap/app.php)
Route::post('/stripe/webhook', [StripeWebhookController::class, 'handle'])->name('stripe.webhook');

// Automatic deployment migration runner (?token=DEPLOY_MIGRATE_TOKEN or authenticated Admin)
Route::get('/deploy/migrate', [MigrationManagerController::class, 'autoDeploy'])->name('deploy.migrate');

// Authentication & Registration (with Firebase Google Sign-In)
Route::controller(LoginController::class)->group(function () {
    Route::get('/login', 'show')->name('login');
    Route::post('/login', 'authenticate')->name('login.attempt');
    Route::get('/register', 'showRegister')->name('register');
    Route::post('/register', 'register')->name('register.store');
    Route::post('/auth/firebase', 'authenticateFirebase')->name('auth.firebase');
    Route::post('/logout', 'logout')->middleware('auth')->name('logout');
});

// Authenticated backend dashboard
Route::middleware('auth')->prefix('dashboard')->name('dashboard.')->group(function () {
    Route::get('/', [OverviewController::class, 'index'])->name('index');
    Route::get('/search', [OverviewController::class, 'search'])->name('search');

    Route::get('/models', [ModelRegistryController::class, 'index'])->name('models.index');
    Route::post('/models', [ModelRegistryController::class, 'store'])->name('models.store');
    Route::put('/models/{model}', [ModelRegistryController::class, 'update'])->name('models.update');
    Route::delete('/models/{model}', [ModelRegistryController::class, 'destroy'])->name('models.destroy');

    Route::get('/endpoints', [ApiEndpointController::class, 'index'])->name('endpoints.index');
    Route::post('/endpoints', [ApiEndpointController::class, 'store'])->name('endpoints.store');
    Route::put('/endpoints/{endpoint}', [ApiEndpointController::class, 'update'])->name('endpoints.update');
    Route::delete('/endpoints/{endpoint}', [ApiEndpointController::class, 'destroy'])->name('endpoints.destroy');

    Route::get('/keys', [ApiKeyController::class, 'index'])->name('keys.index');
    Route::post('/keys', [ApiKeyController::class, 'store'])->name('keys.store');
    Route::put('/keys/{apiKey}', [ApiKeyController::class, 'update'])->name('keys.update');
    Route::patch('/keys/{apiKey}/toggle', [ApiKeyController::class, 'toggle'])->name('keys.toggle');
    Route::delete('/keys/{apiKey}', [ApiKeyController::class, 'destroy'])->name('keys.destroy');

    Route::get('/requests', [InferenceRequestController::class, 'index'])->name('requests.index');
    Route::post('/requests', [InferenceRequestController::class, 'store'])->name('requests.store');
    Route::get('/requests/export', [InferenceRequestController::class, 'export'])->name('requests.export');
    Route::delete('/requests/{inferenceRequest}', [InferenceRequestController::class, 'destroy'])->name('requests.destroy');

    Route::get('/configs', [ConfigurationController::class, 'index'])->name('configs.index');
    Route::post('/configs', [ConfigurationController::class, 'store'])->name('configs.store');
    Route::put('/configs/{configuration}', [ConfigurationController::class, 'update'])->name('configs.update');
    Route::delete('/configs/{configuration}', [ConfigurationController::class, 'destroy'])->name('configs.destroy');

    Route::get('/activity', [ActivityController::class, 'index'])->name('activity.index');

    // Stripe Sandbox Billing
    Route::get('/billing', [BillingController::class, 'index'])->name('billing.index');
    Route::post('/billing/checkout', [BillingController::class, 'checkout'])->name('billing.checkout');
    Route::get('/billing/success', [BillingController::class, 'success'])->name('billing.success');
    Route::get('/billing/cancel', [BillingController::class, 'cancel'])->name('billing.cancel');
    Route::get('/billing/sandbox/{invoice}', [BillingController::class, 'sandboxCheckout'])->name('billing.sandbox');
    Route::post('/billing/sandbox/{invoice}', [BillingController::class, 'completeSandboxCheckout'])->name('billing.sandbox.complete');
    Route::post('/billing/cancel-subscription', [BillingController::class, 'cancelSubscription'])->name('billing.subscription.cancel');
    Route::get('/billing/invoices/{invoice}', [BillingController::class, 'invoice'])->name('billing.invoice');

    // Database Migrations Manager (Administrator only)
    Route::get('/migrations', [MigrationManagerController::class, 'index'])->name('migrations.index');
    Route::post('/migrations/run', [MigrationManagerController::class, 'run'])->name('migrations.run');
    Route::post('/migrations/seed', [MigrationManagerController::class, 'seed'])->name('migrations.seed');
    Route::post('/migrations/cache-clear', [MigrationManagerController::class, 'clearCache'])->name('migrations.cache-clear');
    Route::post('/migrations/rollback', [MigrationManagerController::class, 'rollback'])->name('migrations.rollback');
});
