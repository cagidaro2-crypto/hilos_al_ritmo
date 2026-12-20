<?php

namespace App\Support;

/**
 * Cálculos exactos con cadenas decimales, sin los errores de los números flotantes.
 */
class Decimal
{
    private const PRECISION = 12;

    public static function redondear(string $valor, int $decimales = 2): string
    {
        $ajuste = bcdiv('0.5', bcpow('10', (string) $decimales), $decimales + 1);

        return bccomp($valor, '0', self::PRECISION) < 0
            ? bcsub($valor, $ajuste, $decimales)
            : bcadd($valor, $ajuste, $decimales);
    }

    public static function multiplicar(string $a, string $b, int $decimales = 2): string
    {
        return self::redondear(bcmul($a, $b, self::PRECISION), $decimales);
    }

    /**
     * Costo promedio después de una entrada, o de deshacer una con cantidad negativa.
     */
    public static function promedio(string $existencia, string $promedio, string $cantidad, string $costo): string
    {
        $nueva = bcadd($existencia, $cantidad, 2);
        $valor = bcadd(bcmul($existencia, $promedio, 8), bcmul($cantidad, $costo, 8), 8);

        // Sin existencia, o si deshacer dejara un costo negativo, se conserva el último promedio conocido.
        return bccomp($nueva, '0', 2) > 0 && bccomp($valor, '0', 8) >= 0 ? self::dividir($valor, $nueva, 6) : $promedio;
    }

    public static function dividir(string $a, string $b, int $decimales = 2): string
    {
        return self::redondear(bcdiv($a, $b, self::PRECISION), $decimales);
    }
}
