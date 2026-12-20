<?php

namespace App\Enums;

enum ClasificacionMaterial: string
{
    case Hilo = 'hilo';
    case Cuenta = 'cuenta';
    case Accesorio = 'accesorio';
    case Otro = 'otro';

    /**
     * @return array<string, string>
     */
    public static function opciones(): array
    {
        return array_column(array_map(fn (self $caso): array => [$caso->value, $caso->name], self::cases()), 1, 0);
    }
}
