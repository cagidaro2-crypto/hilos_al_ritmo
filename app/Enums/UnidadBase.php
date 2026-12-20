<?php

namespace App\Enums;

enum UnidadBase: string
{
    case Centimetro = 'cm';
    case Unidad = 'unidad';

    public function etiqueta(): string
    {
        return match ($this) {
            self::Centimetro => 'Centímetros (hilos)',
            self::Unidad => 'Unidades (cuentas, dijes, broches)',
        };
    }

    /**
     * Unidades en las que se puede comprar o ajustar un material con esta unidad base.
     *
     * @return array<int, UnidadMedida>
     */
    public function unidadesPermitidas(): array
    {
        return match ($this) {
            self::Centimetro => [UnidadMedida::Centimetro, UnidadMedida::Metro, UnidadMedida::Rollo],
            self::Unidad => [UnidadMedida::Unidad],
        };
    }
}
