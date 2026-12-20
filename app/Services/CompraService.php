<?php

namespace App\Services;

use App\Enums\EstadoOperacion;
use App\Enums\TipoMovimiento;
use App\Enums\UnidadMedida;
use App\Exceptions\OperacionInvalida;
use App\Models\Compra;
use App\Models\DetalleCompra;
use App\Models\Material;
use App\Models\User;
use App\Support\Consecutivo;
use App\Support\Decimal;
use Illuminate\Support\Facades\DB;

class CompraService
{
    public function __construct(private InventarioService $inventario, private ConversorUnidades $conversor) {}

    /**
     * Guarda el borrador y, si se pide, lo confirma en la misma transacción.
     *
     * @param  array{proveedor_id: int, fecha: string, observaciones: string|null}  $datos
     * @param  array<int, array{material_id: int, cantidad: string, unidad: string, precio_unitario: string}>  $detalles
     */
    public function guardar(Compra $compra, array $datos, array $detalles, bool $confirmar, User $usuario): Compra
    {
        return DB::transaction(function () use ($compra, $datos, $detalles, $confirmar, $usuario): Compra {
            if ($compra->exists) {
                $compra = $this->bloquear($compra, EstadoOperacion::Borrador, 'Solo se puede editar una compra en borrador.');
                $compra->update($datos);
                $compra->detalles()->delete();
            } else {
                $compra->fill([...$datos, 'user_id' => $usuario->id]);
                Consecutivo::guardar($compra, 'numero', 'COM');
            }

            $materiales = Material::findMany(array_column($detalles, 'material_id'))->keyBy('id');
            $total = '0';

            foreach ($detalles as $detalle) {
                $subtotal = Decimal::multiplicar((string) $detalle['cantidad'], (string) $detalle['precio_unitario']);
                $total = bcadd($total, $subtotal, 2);

                $compra->detalles()->create([
                    ...$detalle,
                    'cantidad_base' => $this->conversor->aBase($materiales[$detalle['material_id']], (string) $detalle['cantidad'], UnidadMedida::from($detalle['unidad'])),
                    'subtotal' => $subtotal,
                ]);
            }

            $compra->update(['total' => $total]);

            return $confirmar ? $this->confirmar($compra, $usuario) : $compra;
        });
    }

    /**
     * Suma los materiales al inventario y deja el último precio como referencia del material.
     */
    public function confirmar(Compra $compra, User $usuario): Compra
    {
        return DB::transaction(function () use ($compra, $usuario): Compra {
            $compra = $this->bloquear($compra, EstadoOperacion::Borrador, 'Esta compra ya no está en borrador.');

            // Siempre en el mismo orden, para que dos operaciones simultáneas no se bloqueen entre sí.
            foreach ($compra->detalles()->with('material')->orderBy('material_id')->orderBy('id')->get() as $detalle) {
                $this->inventario->mover($detalle->material, TipoMovimiento::Compra, $detalle->cantidad_base, $usuario, $this->costoBase($detalle), $compra, $compra->numero);
                $detalle->material->update(['precio_compra' => $detalle->precio_unitario, 'unidad_compra' => $detalle->unidad]);
            }

            $compra->update(['estado' => EstadoOperacion::Confirmada]);

            return $compra;
        });
    }

    /**
     * Retira del inventario lo que entró. Falla si ese material ya se usó.
     */
    public function anular(Compra $compra, User $usuario): void
    {
        DB::transaction(function () use ($compra, $usuario): void {
            $compra = $this->bloquear($compra, EstadoOperacion::Confirmada, 'Solo se puede anular una compra confirmada.');

            foreach ($compra->detalles()->with('material')->orderBy('material_id')->orderBy('id')->get() as $detalle) {
                $this->inventario->mover($detalle->material, TipoMovimiento::Anulacion, bcmul($detalle->cantidad_base, '-1', 2), $usuario, $this->costoBase($detalle), $compra, $compra->numero);
            }

            $compra->update(['estado' => EstadoOperacion::Anulada]);
        });
    }

    /**
     * Parte del subtotal real, así el costo no depende de que hoy el rollo traiga otra medida.
     */
    private function costoBase(DetalleCompra $detalle): string
    {
        return Decimal::dividir($detalle->subtotal, $detalle->cantidad_base, 6);
    }

    private function bloquear(Compra $compra, EstadoOperacion $esperado, string $mensaje): Compra
    {
        $actual = Compra::lockForUpdate()->findOrFail($compra->id);

        return $actual->estado === $esperado ? $actual : throw new OperacionInvalida($mensaje);
    }
}
