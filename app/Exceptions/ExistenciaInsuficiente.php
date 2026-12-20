<?php

namespace App\Exceptions;

use App\Models\Material;
use App\Support\Formato;

class ExistenciaInsuficiente extends OperacionInvalida
{
    public function __construct(public readonly Material $material, public readonly string $faltante)
    {
        parent::__construct(sprintf('Faltan %s %s de %s.', Formato::numero($faltante), $material->unidad_base->value, $material->nombre));
    }
}
