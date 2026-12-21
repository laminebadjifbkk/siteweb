<?php

namespace App\Http\Requests\Auth;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\TooManyRequestsHttpException;
use Illuminate\Support\Facades\Http;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    /* public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    } */

        public function rules(): array
{
    return [
        'email' => ['required', 'string', 'email'],
        'password' => ['required', 'string'],

        'g-recaptcha-response' => [
            'required',
            'string',
            function ($attribute, $value, $fail) {
                $secret = config('services.recaptcha.secret_key');

                if (empty($secret)) {
                    $fail('La configuration reCAPTCHA est absente.');
                    return;
                }

                try {
                    $response = Http::asForm()
                        ->timeout(5)
                        ->post('https://www.google.com/recaptcha/api/siteverify', [
                            'secret' => $secret,
                            'response' => $value,
                            'remoteip' => $this->ip(),
                        ]);

                    if (
                        ! $response->successful()
                        || $response->json('success') !== true
                    ) {
                        $fail('Veuillez confirmer que vous n’êtes pas un robot.');
                    }
                } catch (\Throwable $e) {
                    report($e);

                    $fail('La vérification de sécurité est indisponible. Veuillez réessayer.');
                }
            },
        ],
    ];
}

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @throws ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        if (! Auth::attempt($this->only('email', 'password'), $this->boolean('remember'))) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'email' => trans('auth.failed'),
            ]);
        }

        RateLimiter::clear($this->throttleKey());
    }

    /**
     * Ensure the login request is not rate limited.
     *
     * @throws TooManyRequestsHttpException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw new TooManyRequestsHttpException(
            $seconds,
            "Trop de tentatives de connexion. Veuillez réessayer dans {$seconds} secondes."
        );
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('email')).'|'.$this->ip());
    }
}
