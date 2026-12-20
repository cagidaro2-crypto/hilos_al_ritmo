<?php

namespace App\Console\Commands;

use App\Models\Rol;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class CrearAdministrador extends Command
{
    protected $signature = 'admin:crear {email : Correo de la cuenta} {--nombre=Administrador : Nombre visible}';

    protected $description = 'Crea una cuenta de administrador, o le cambia la contraseña si ya existe';

    public function handle(): int
    {
        $datos = [
            'email' => $this->argument('email'),
            'password' => $this->secret('Escribe la contraseña (mínimo 8 caracteres, no se verá al escribir)'),
            'password_confirmation' => $this->secret('Escríbela otra vez'),
        ];

        $validador = Validator::make($datos, [
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        if ($validador->fails()) {
            foreach ($validador->errors()->all() as $mensaje) {
                $this->error($mensaje);
            }

            return self::FAILURE;
        }

        $usuario = User::firstOrNew(['email' => $datos['email']]);
        $usuario->forceFill([
            'name' => $usuario->name ?? $this->option('nombre'),
            'password' => $datos['password'],
            'rol_id' => Rol::firstOrCreate(['nombre' => Rol::ADMINISTRADOR])->id,
            'activo' => true,
        ])->save();

        $this->info('Cuenta de administrador lista: '.$usuario->email);

        return self::SUCCESS;
    }
}
