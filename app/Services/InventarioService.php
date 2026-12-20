<?php

namespace App\Services;

use App\Enums\TipoMovimiento;
use App\Exceptions\ExistenciaInsuficiente;
use App\Models\Material;
use App\Models\MovimientoInventario;
use App\Models\User;
use App\Support\Decimal;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class InventarioService
{
    /**
     * Única puerta de entrada para cambiar la existencia de un material.
     *
     * @param  string  $cantidad  En unidad base: positiva si entra, negativa si sale
     * @param  string|null  $costo  Costo por unidad base; si falta, se usa el promedio actual
     *
     * @throws ExistenciaInsuficiente
     */
    public function mover(Material $material, TipoMovimiento $tipo, string $cantidad, ?User $usuario, ?string $costo = null, ?Model $origen = null, ?string $observaciones = null): MovimientoInventario
    {
        return DB::transaction(function () use ($material, $tipo, $cantidad, $usuario, $costo, $origen, $observaciones): MovimientoInventario {
            // El bloqueo evita que dos operaciones simultáneas usen el mismo saldo.
            $actual = Material::lockForUpdate()->findOrFail($material->id);
            $anterior = $actual->existencia;
            $nuevo = bcadd($anterior, $cantidad, 2);

            if (bccomp($nuevo, '0', 2) < 0) {
                throw new ExistenciaInsuficiente($actual, bcmul($nuevo, '-1', 2));
            }

            $costo ??= $actual->costo_promedio;

            if (bccomp($cantidad, '0', 2) > 0 || $tipo === TipoMovimiento::Anulacion) {
                $actual->costo_promedio = Decimal::promedio($anterior, $actual->costo_promedio, $cantidad, $costo);
            }

            $actual->existencia = $nuevo;
            $actual->save();

            $movimiento = new MovimientoInventario([
                'material_id' => $actual->id,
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
            $material->setRawAttributes($actual->getAttributes(), true);

            return $movimiento;
        });
    }
}
