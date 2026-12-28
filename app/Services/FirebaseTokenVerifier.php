<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class FirebaseTokenVerifier
{
    private const CERTS_URL = 'https://www.googleapis.com/robot/v1/metadata/x509/securetoken@system.gserviceaccount.com';

    /**
     * Verify a Firebase ID token (RS256 JWT) against Google's public X.509 certificates.
     *
     * @return array{uid: string, email: string, name: string, picture: ?string, email_verified: bool}
     */
    public function verify(string $idToken): array
    {
        $projectId = (string) config('services.firebase.project_id', '');
        if ($projectId === '') {
            throw new \RuntimeException('Firebase project ID is not configured.');
        }

        $segments = explode('.', $idToken);
        if (count($segments) !== 3) {
            throw new \RuntimeException('Malformed Firebase ID token.');
        }

        [$headerB64, $payloadB64, $signatureB64] = $segments;

        $header = json_decode($this->base64UrlDecode($headerB64), true);
        $payload = json_decode($this->base64UrlDecode($payloadB64), true);
        $signature = $this->base64UrlDecode($signatureB64);

        if (! is_array($header) || ! is_array($payload)) {
            throw new \RuntimeException('Invalid Firebase ID token payload.');
        }

        if (($header['alg'] ?? '') !== 'RS256' || empty($header['kid'])) {
            throw new \RuntimeException('Unsupported Firebase token signing algorithm.');
        }

        $certs = $this->getGoogleCertificates();
        $kid = (string) $header['kid'];
        if (! isset($certs[$kid])) {
            Cache::forget('firebase_google_x509_certs');
            $certs = $this->getGoogleCertificates();
        }

        if (! isset($certs[$kid])) {
            throw new \RuntimeException('Unable to find matching Google signing certificate.');
        }

        $pubKey = openssl_pkey_get_public($certs[$kid]);
        if ($pubKey === false) {
            throw new \RuntimeException('Invalid Google X.509 public key.');
        }

        $signingInput = $headerB64.'.'.$payloadB64;
        $valid = openssl_verify($signingInput, $signature, $pubKey, OPENSSL_ALGO_SHA256);
        if ($valid !== 1) {
            throw new \RuntimeException('Firebase ID token signature verification failed.');
        }

        $now = time();
        $expectedIssuer = 'https://securetoken.google.com/'.$projectId;

        if (($payload['aud'] ?? '') !== $projectId) {
            throw new \RuntimeException('Firebase token audience mismatch.');
        }
        if (($payload['iss'] ?? '') !== $expectedIssuer) {
            throw new \RuntimeException('Firebase token issuer mismatch.');
        }
        if (empty($payload['exp']) || (int) $payload['exp'] <= $now) {
            throw new \RuntimeException('Firebase token has expired.');
        }
        if (empty($payload['iat']) || (int) $payload['iat'] > ($now + 300)) {
            throw new \RuntimeException('Firebase token issued-at time is invalid.');
        }
        if (empty($payload['sub']) || empty($payload['email'])) {
            throw new \RuntimeException('Firebase token is missing required user claims.');
        }

        return [
            'uid' => (string) $payload['sub'],
            'email' => strtolower(trim((string) $payload['email'])),
            'name' => trim((string) ($payload['name'] ?? explode('@', (string) $payload['email'])[0])),
            'picture' => isset($payload['picture']) ? (string) $payload['picture'] : null,
            'email_verified' => (bool) ($payload['email_verified'] ?? false),
        ];
    }

    /**
     * @return array<string, string>
     */
    private function getGoogleCertificates(): array
    {
        return Cache::remember('firebase_google_x509_certs', 3600, function () {
            $res = Http::timeout(10)->get(self::CERTS_URL);
            if (! $res->successful()) {
                throw new \RuntimeException('Could not fetch Google Firebase signing certificates.');
            }

            $json = $res->json();

            return is_array($json) ? $json : [];
        });
    }

    private function base64UrlDecode(string $input): string
    {
        $remainder = strlen($input) % 4;
        if ($remainder) {
            $input .= str_repeat('=', 4 - $remainder);
        }

        $decoded = base64_decode(strtr($input, '-_', '+/'), true);

        return $decoded === false ? '' : $decoded;
    }
}
