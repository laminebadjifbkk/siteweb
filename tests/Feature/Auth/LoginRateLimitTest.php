<?php

namespace Tests\Feature\Auth;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Tests\TestCase;

class LoginRateLimitTest extends TestCase
{
    public function test_login_returns_429_when_five_attempts_already_exist(): void
    {
        config(['app.url' => 'http://localhost']);
        url()->forceRootUrl('http://localhost');

        $email = 'audit-v2@example.invalid';
        $ip = '192.0.2.123';

        config([
            'services.recaptcha.secret_key' => 'test-secret',
        ]);

        Http::fake([
            'https://www.google.com/recaptcha/api/siteverify' => Http::response([
                'success' => true,
            ], 200),
        ]);

        $key = Str::transliterate(Str::lower($email).'|'.$ip);

        RateLimiter::clear($key);

        try {
            for ($i = 0; $i < 5; $i++) {
                RateLimiter::hit($key, 60);
            }

            $response = $this
                ->withServerVariables(['REMOTE_ADDR' => $ip])
                ->postJson('/login', [
                    'email' => $email,
                    'password' => 'mot-de-passe-fictif',
                    'g-recaptcha-response' => 'token-fictif',
                ]);

            $response
                ->assertStatus(429)
                ->assertJson([
                    'message' => 'Trop de tentatives de connexion. Veuillez réessayer dans 60 secondes.',
                ])
                ->assertHeader('Retry-After');

            $this->assertSame(5, RateLimiter::attempts($key));
        } finally {
            RateLimiter::clear($key);
        }
    }
}
