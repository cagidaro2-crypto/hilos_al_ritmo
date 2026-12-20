<?php

namespace App\Enums;

enum EstadoOperacion: string
{
    case Borrador = 'borrador';
    case Confirmada = 'confirmada';
    case Anulada = 'anulada';

    public function insignia(): string
    {
        return match ($this) {
            self::Borrador => 'aviso',
            self::Confirmada => 'exito',
            self::Anulada => 'neutro',
        };
    }
}
