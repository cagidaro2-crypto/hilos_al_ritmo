<?php

namespace App\Services;

use App\Enums\TipoMovimiento;
use App\Exceptions\ProductoInsuficiente;
use App\Models\MovimientoProducto;
use App\Models\ProductoTerminado;
use App\Models\User;
use App\Support\Decimal;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class ProductoService
{
    /**
     * Única puerta de entrada para cambiar la existencia de manillas terminadas.
     *
     * @param  int  $cantidad  Positiva si entra, negativa si sale
     * @param  string|null  $costo  Costo por manilla; si falta, se usa el promedio actual
     *
     * @throws ProductoInsuficiente
     */
    public function mover(ProductoTerminado $producto, TipoMovimiento $tipo, int $cantidad, ?User $usuario, ?string $costo = null, ?Model $origen = null, ?string $observaciones = null): MovimientoProducto
    {
        return DB::transaction(function () use ($producto, $tipo, $cantidad, $usuario, $costo, $origen, $observaciones): MovimientoProducto {
            $actual = ProductoTerminado::lockForUpdate()->findOrFail($producto->id);
            $anterior = $actual->existencia;
            $nuevo = $anterior + $cantidad;

            if ($nuevo < 0) {
                throw new ProductoInsuficiente($actual, -$nuevo);
            }

            $costo ??= $actual->costo_promedio;

            if ($cantidad > 0 || $tipo === TipoMovimiento::Anulacion) {
                $actual->costo_promedio = Decimal::promedio((string) $anterior, $actual->costo_promedio, (string) $cantidad, $costo);
            }

            $actual->existencia = $nuevo;
            $actual->save();

            $movimiento = new MovimientoProducto([
                'producto_terminado_id' => $actual->id,
                'user_id' => $usuario?->id,
                'tipo' => $tipo,
                'cantidad' => $cantidad,
                'saldo_anterior' => $anterior,
                'saldo_nuevo' => $nuevo,
                'costo_unitario' => $costo,
                'observaciones' => $observaciones,
                'fecha' => now(),
            ]);

            if ($origen !== null) {
                $movimiento->origen()->associate($origen);
            }

            $movimiento->save();

            return $movimiento;
        });
    }
}
