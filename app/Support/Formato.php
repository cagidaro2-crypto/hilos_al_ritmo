<?php

namespace App\Support;

class Formato
{
    /**
     * 1234.50 se muestra como 1.234,5
     */
    public static function numero(string|int|float|null $valor, int $decimales = 2): string
    {
        $texto = number_format((float) $valor, $decimales, ',', '.');

        return str_contains($texto, ',') ? rtrim(rtrim($texto, '0'), ',') : $texto;
    }

    public static function dinero(string|int|float|null $valor): string
    {
        $numero = self::numero($valor);

        return str_starts_with($numero, '-') ? '-$ '.substr($numero, 1) : '$ '.$numero;
    }
}
