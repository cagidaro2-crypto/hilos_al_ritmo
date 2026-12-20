<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Consecutivo
{
    /**
     * Guarda un registro nuevo con un código como COM-0001.
     * Usa el id, que no se repite aunque dos personas guarden a la vez.
     */
    public static function guardar(Model $modelo, string $campo, string $prefijo): void
    {
        $modelo->forceFill([$campo => Str::random(30)])->save();
        $modelo->forceFill([$campo => sprintf('%s-%04d', $prefijo, $modelo->getKey())])->save();
        $modelo->refresh();
    }
}
