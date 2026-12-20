<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Validator;

class UsuarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('usuarios');
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['activo' => $this->boolean('activo')]);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $usuario = $this->route('usuario');

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($usuario)],
            'password' => [$usuario ? 'nullable' : 'required', 'confirmed', Password::min(8)],
            'rol_id' => ['required', 'integer', Rule::exists('roles', 'id')],
            'activo' => ['boolean'],
            'permisos' => ['array'],
            'permisos.*' => ['integer', Rule::exists('permisos', 'id')],
        ];
    }

    /**
     * Nadie puede quitarse a sí mismo el acceso: así siempre queda un administrador.
     *
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $usuario = $this->route('usuario');

                if (! $usuario instanceof User || ! $usuario->is($this->user())) {
                    return;
                }

                if (! $this->boolean('activo') || (int) $this->input('rol_id') !== $usuario->rol_id) {
                    $validator->errors()->add('rol_id', 'No puedes cambiar tu propio rol ni desactivar tu cuenta.');
                }
            },
        ];
    }
}
