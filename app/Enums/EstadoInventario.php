<?php

namespace App\Enums;

enum EstadoInventario: string
{
    case Disponible = 'disponible';
    case Bajo = 'bajo';
    case Agotado = 'agotado';

    public function etiqueta(): string
    {
        return match ($this) {
            self::Disponible => 'Disponible',
            self::Bajo => 'Stock bajo',
            self::Agotado => 'Agotado',
        };
    }

    public function insignia(): string
    {
        return match ($this) {
            self::Disponible => 'exito',
            self::Bajo => 'aviso',
            self::Agotado => 'error',
        };
    }
}
