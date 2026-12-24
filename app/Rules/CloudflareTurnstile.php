<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Http;

class CloudflareTurnstile implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! config('services.turnstile.enabled')) {
            return;
        }

        if (! is_string($value) || trim($value) === '') {
            $fail('Please complete the security verification check.');

            return;
        }

        try {
            $response = Http::asForm()
                ->timeout(8)
                ->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                    'secret' => (string) config('services.turnstile.secret_key'),
                    'response' => $value,
                    'remoteip' => request()?->ip(),
                ]);

            if (! $response->successful() || ! $response->json('success')) {
                $fail('Security verification failed. Please try again.');
            }
        } catch (\Throwable) {
            $fail('Unable to verify security check right now. Please try again.');
        }
    }
}
