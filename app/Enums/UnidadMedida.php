<?php

namespace App\Enums;

enum UnidadMedida: string
{
    case Centimetro = 'cm';
    case Metro = 'm';
    case Unidad = 'unidad';
    case Rollo = 'rollo';

    public function etiqueta(): string
    {
        return match ($this) {
            self::Centimetro => 'Centímetros',
            self::Metro => 'Metros',
            self::Unidad => 'Unidades',
            self::Rollo => 'Rollos',
        };
    }

    public function singular(): string
    {
        return match ($this) {
            self::Centimetro => 'centímetro',
            self::Metro => 'metro',
            self::Unidad => 'unidad',
            self::Rollo => 'rollo',
        };
    }

    /**
     * @return array<string, string>
     */
    public static function opciones(): array
    {
        return array_column(array_map(fn (self $caso): array => [$caso->value, $caso->etiqueta()], self::cases()), 1, 0);
    }
}
