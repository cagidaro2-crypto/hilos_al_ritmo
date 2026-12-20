<?php

namespace App\Services;

use App\Enums\UnidadMedida;
use App\Models\Material;
use App\Support\Decimal;
use InvalidArgumentException;

class ConversorUnidades
{
    private const CM_POR_METRO = '100';

    /**
     * Cuántas unidades base (cm o unidades) contiene una unidad de medida del material.
     */
    public function factor(Material $material, UnidadMedida $unidad): string
    {
        if (! in_array($unidad, $material->unidad_base->unidadesPermitidas(), true)) {
            throw new InvalidArgumentException("{$material->nombre} no se puede medir en {$unidad->etiqueta()}.");
        }

        return match ($unidad) {
            UnidadMedida::Centimetro, UnidadMedida::Unidad => '1',
            UnidadMedida::Metro => self::CM_POR_METRO,
            UnidadMedida::Rollo => $material->cm_por_rollo ?? throw new InvalidArgumentException("Falta indicar cuántos centímetros trae el rollo de {$material->nombre}."),
        };
    }

    public function aBase(Material $material, string $cantidad, UnidadMedida $unidad): string
    {
        return Decimal::multiplicar($cantidad, $this->factor($material, $unidad));
    }

    /**
     * Costo de una unidad base a partir del precio de la unidad comprada.
     */
    public function costoBase(Material $material, string $precio, UnidadMedida $unidad): string
    {
        return Decimal::dividir($precio, $this->factor($material, $unidad), 6);
    }
}
