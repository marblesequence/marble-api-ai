<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Rules\CloudflareTurnstile;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function show(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('dashboard.index');
        }

        return view('auth.login', [
            'demoAccounts' => [
                ['role' => 'Administrator', 'email' => 'admin@marblesequence.com', 'access' => 'Full platform CRUD, key revocation, audit inquiries'],
                ['role' => 'ML Engineer', 'email' => 'ml@marblesequence.com', 'access' => 'Models, endpoints, configs, and request logs'],
                ['role' => 'Developer', 'email' => 'dev@marblesequence.com', 'access' => 'Manage own API keys and log inference requests'],
                ['role' => 'Viewer', 'email' => 'viewer@marblesequence.com', 'access' => 'Read-only access to dashboards and audit records'],
            ],
        ]);
    }

    public function authenticate(Request $request): RedirectResponse
    {
        $rules = [
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ];

        if (config('services.turnstile.enabled')) {
            $rules['cf-turnstile-response'] = ['required', new CloudflareTurnstile];
        }

        $validated = $request->validate($rules);
        $credentials = [
            'email' => $validated['email'],
            'password' => $validated['password'],
        ];

        $remember = $request->boolean('remember');

        if (! Auth::attempt($credentials, $remember)) {
            return back()
                ->withInput($request->only('email', 'remember'))
                ->withErrors(['email' => 'These credentials do not match our records.']);
        }

        $request->session()->regenerate();

        ActivityLogger::record(
            'logged_in',
            'auth',
            Auth::user()->email,
            Auth::user()->name.' ('.Auth::user()->roleLabel().') signed into the dashboard.'
        );

        return redirect()->intended(route('dashboard.index'));
    }

    public function logout(Request $request): RedirectResponse
    {
        if (Auth::check()) {
            ActivityLogger::record(
                'logged_out',
                'auth',
                Auth::user()->email,
                Auth::user()->name.' signed out of the dashboard.'
            );
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'You have been signed out.');
    }
}
