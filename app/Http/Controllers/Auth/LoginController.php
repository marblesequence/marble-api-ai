<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Rules\CloudflareTurnstile;
use App\Services\FirebaseTokenVerifier;
use App\Support\ActivityLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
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

    public function showRegister(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('dashboard.index');
        }

        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $rules = [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160', 'unique:users,email'],
            'department' => ['nullable', 'string', 'max:100'],
            'password' => ['required', 'string', 'confirmed', Password::min(8)->mixedCase()->numbers()->symbols()],
        ];

        if (config('services.turnstile.enabled')) {
            $rules['cf-turnstile-response'] = ['required', new CloudflareTurnstile];
        }

        $validated = $request->validate($rules);

        $user = User::create([
            'name' => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
            'department' => ! empty($validated['department']) ? trim($validated['department']) : 'Engineering',
            'role' => User::ROLE_DEVELOPER,
            'password' => $validated['password'],
        ]);

        Auth::login($user, true);
        $request->session()->regenerate();

        ActivityLogger::record(
            'registered',
            'auth',
            $user->email,
            $user->name.' created a new Developer workspace account.'
        );

        return redirect()->route('dashboard.index')->with('status', 'Welcome to MarbleSequence, '.$user->name.'!');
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

    public function authenticateFirebase(Request $request, FirebaseTokenVerifier $verifier): JsonResponse
    {
        $validated = $request->validate([
            'id_token' => ['required', 'string'],
        ]);

        try {
            $claims = $verifier->verify($validated['id_token']);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Google authentication failed: '.$e->getMessage(),
            ], 401);
        }

        $user = User::where('firebase_uid', $claims['uid'])
            ->orWhere('email', $claims['email'])
            ->first();

        if (! $user) {
            $user = User::create([
                'name' => $claims['name'] !== '' ? $claims['name'] : 'Google User',
                'email' => $claims['email'],
                'firebase_uid' => $claims['uid'],
                'avatar_url' => $claims['picture'],
                'role' => User::ROLE_DEVELOPER,
                'department' => 'Engineering',
                'password' => Str::random(32),
                'email_verified_at' => $claims['email_verified'] ? now() : null,
            ]);
            $action = 'registered';
            $detail = $user->name.' registered via Firebase Google Sign-In.';
        } else {
            $user->forceFill([
                'firebase_uid' => $claims['uid'],
                'avatar_url' => $claims['picture'] ?: $user->avatar_url,
                'email_verified_at' => $user->email_verified_at ?: ($claims['email_verified'] ? now() : null),
            ])->save();
            $action = 'logged_in';
            $detail = $user->name.' signed in via Firebase Google Sign-In.';
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        ActivityLogger::record($action, 'auth', $user->email, $detail);

        return response()->json([
            'status' => 'authenticated',
            'redirect' => route('dashboard.index'),
        ]);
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
