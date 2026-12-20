<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    private const MAXIMO_INTENTOS = 5;

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Comprueba las credenciales. Las cuentas desactivadas reciben el mismo mensaje
     * que una contraseña incorrecta, para no revelar qué correos existen.
     *
     * @throws ValidationException
     */
    public function autenticar(): void
    {
        $clave = Str::transliterate(Str::lower($this->string('email')).'|'.$this->ip());

        if (RateLimiter::tooManyAttempts($clave, self::MAXIMO_INTENTOS)) {
            throw ValidationException::withMessages([
                'email' => __('auth.throttle', ['seconds' => RateLimiter::availableIn($clave)]),
            ]);
        }

        if (! Auth::attempt([...$this->safe()->only(['email', 'password']), 'activo' => true], $this->boolean('remember'))) {
            RateLimiter::hit($clave);

            throw ValidationException::withMessages(['email' => __('auth.failed')]);
        }

        RateLimiter::clear($clave);
    }
}
