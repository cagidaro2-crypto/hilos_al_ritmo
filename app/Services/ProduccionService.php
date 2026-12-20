<?php

namespace App\Services;

use App\Enums\EstadoOperacion;
use App\Enums\EstadoRegistro;
use App\Enums\TipoMovimiento;
use App\Exceptions\OperacionInvalida;
use App\Models\Diseno;
use App\Models\Material;
use App\Models\Produccion;
use App\Models\User;
use App\Support\Consecutivo;
use App\Support\Decimal;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ProduccionService
{
    public function __construct(private InventarioService $inventario, private ProductoService $productos) {}

    /**
     * Consumo total por material, lo que hay y lo que falta.
     *
     * @return Collection<int, array{material: Material, requerido: string, faltante: string, queda: string, costo: string}>
     */
    public function calcular(Diseno $diseno, int $cantidad, bool $bloquear = false): Collection
    {
        // Un mismo hilo puede aparecer varias veces en el diseño: se suma antes de comparar.
        $consumos = [];

        foreach ($diseno->materiales()->get() as $linea) {
            $consumos[$linea->material_id] = bcadd($consumos[$linea->material_id] ?? '0', bcmul($linea->consumoPorManilla(), (string) $cantidad, 2), 2);
        }

        return Material::whereKey(array_keys($consumos))
            ->orderBy('id')
            ->when($bloquear, fn ($query) => $query->lockForUpdate())
            ->get()
            ->map(function (Material $material) use ($consumos): array {
                $requerido = $consumos[$material->id];
                $queda = bcsub($material->existencia, $requerido, 2);

                return [
                    'material' => $material,
                    'requerido' => $requerido,
                    'faltante' => bccomp($queda, '0', 2) < 0 ? bcmul($queda, '-1', 2) : '0.00',
                    'queda' => $queda,
                    'costo' => Decimal::multiplicar($requerido, $material->costo_promedio),
                ];
            });
    }

    /**
     * Descuenta los materiales, suma las manillas y guarda los costos de ese momento. Todo o nada.
     */
    public function registrar(Diseno $diseno, int $cantidad, string $costoAdicional, ?string $observaciones, User $usuario): Produccion
    {
        return DB::transaction(function () use ($diseno, $cantidad, $costoAdicional, $observaciones, $usuario): Produccion {
            $lineas = $this->calcular($diseno, $cantidad, bloquear: true);

            if ($lineas->isEmpty() || $diseno->estado !== EstadoRegistro::Activo) {
                throw new OperacionInvalida('Este diseño está inactivo o no tiene materiales.');
            }

            $faltantes = $lineas->filter(fn (array $linea): bool => bccomp($linea['faltante'], '0', 2) > 0);

            if ($faltantes->isNotEmpty()) {
                throw new OperacionInvalida('No alcanza el material. Faltan '.$faltantes->map(fn (array $linea): string => $linea['material']->conUnidad($linea['faltante']).' de '.$linea['material']->nombre)->join(', ', ' y ').'.');
            }

            $materiales = $lineas->reduce(fn (string $total, array $linea): string => bcadd($total, $linea['costo'], 2), '0');
            $produccion = new Produccion([
                'diseno_id' => $diseno->id,
                'user_id' => $usuario->id,
                'fecha' => now(),
                'cantidad' => $cantidad,
                'costo_materiales' => $materiales,
                'costo_adicional' => $costoAdicional,
                'costo_unitario' => Decimal::dividir(bcadd($materiales, $costoAdicional, 2), (string) $cantidad, 6),
                'observaciones' => $observaciones,
            ]);
            Consecutivo::guardar($produccion, 'numero', 'PRD');

            foreach ($lineas as $linea) {
                $produccion->detalles()->create([
                    'material_id' => $linea['material']->id,
                    'cantidad' => $linea['requerido'],
                    'costo_unitario' => $linea['material']->costo_promedio,
                    'subtotal' => $linea['costo'],
                ]);
                $this->inventario->mover($linea['material'], TipoMovimiento::Produccion, bcmul($linea['requerido'], '-1', 2), $usuario, origen: $produccion, observaciones: $produccion->numero);
            }

            $this->productos->mover($diseno->productoTerminado()->firstOrFail(), TipoMovimiento::Produccion, $cantidad, $usuario, $produccion->costo_unitario, $produccion, $produccion->numero);

            return $produccion;
        });
    }

    /**
     * Retira las manillas y devuelve los materiales. Falla si esas manillas ya se vendieron.
     */
    public function anular(Produccion $produccion, User $usuario): void
    {
        DB::transaction(function () use ($produccion, $usuario): void {
            $produccion = Produccion::lockForUpdate()->findOrFail($produccion->id);

            if ($produccion->estado !== EstadoOperacion::Confirmada) {
                throw new OperacionInvalida('Esta producción ya está anulada.');
            }

            foreach ($produccion->detalles()->with('material')->orderBy('material_id')->get() as $detalle) {
                $this->inventario->mover($detalle->material, TipoMovimiento::Anulacion, $detalle->cantidad, $usuario, $detalle->costo_unitario, $produccion, $produccion->numero);
            }

            $this->productos->mover($produccion->diseno->productoTerminado, TipoMovimiento::Anulacion, -$produccion->cantidad, $usuario, $produccion->costo_unitario, $produccion, $produccion->numero);
            $produccion->update(['estado' => EstadoOperacion::Anulada]);
        });
    }
}
