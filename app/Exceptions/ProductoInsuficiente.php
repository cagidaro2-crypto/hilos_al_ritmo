<?php

namespace App\Exceptions;

use App\Models\ProductoTerminado;

class ProductoInsuficiente extends OperacionInvalida
{
    public function __construct(public readonly ProductoTerminado $producto, public readonly int $faltante)
    {
        parent::__construct(sprintf('%s %d %s de %s.', $faltante === 1 ? 'Falta' : 'Faltan', $faltante, $faltante === 1 ? 'manilla' : 'manillas', $producto->diseno->nombre));
    }
}
