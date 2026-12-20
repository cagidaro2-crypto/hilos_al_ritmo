<?php

namespace App\Services;

use App\Enums\EstadoOperacion;
use App\Enums\TipoMovimiento;
use App\Exceptions\OperacionInvalida;
use App\Models\ProductoTerminado;
use App\Models\User;
use App\Models\Venta;
use App\Support\Consecutivo;
use Illuminate\Support\Facades\DB;

class VentaService
{
    public function __construct(private ProductoService $productos) {}

    /**
     * Descuenta las manillas y guarda su costo actual, que ya no cambia aunque los materiales suban.
     *
     * @param  array{cliente_id: int, metodo_pago_id: int, observaciones: string|null}  $datos
     * @param  array<int, array{producto_terminado_id: int, cantidad: int, precio_unitario: string, descuento?: string|null}>  $detalles
     */
    public function registrar(array $datos, array $detalles, User $usuario): Venta
    {
        return DB::transaction(function () use ($datos, $detalles, $usuario): Venta {
            $productos = ProductoTerminado::with('diseno')->whereKey(array_column($detalles, 'producto_terminado_id'))->orderBy('id')->lockForUpdate()->get()->keyBy('id');
            $subtotal = $descuento = '0';
            $lineas = [];

            foreach ($detalles as $detalle) {
                $bruto = bcmul((string) $detalle['precio_unitario'], (string) $detalle['cantidad'], 2);
                $rebaja = (string) ($detalle['descuento'] ?? '0');
                $subtotal = bcadd($subtotal, $bruto, 2);
                $descuento = bcadd($descuento, $rebaja, 2);
                $lineas[$detalle['producto_terminado_id']] = [
                    ...$detalle,
                    'descuento' => $rebaja,
                    'costo_unitario' => $productos[$detalle['producto_terminado_id']]->costo_promedio,
                    'subtotal' => bcsub($bruto, $rebaja, 2),
                ];
            }

            $venta = new Venta([...$datos, 'user_id' => $usuario->id, 'fecha' => now(), 'subtotal' => $subtotal, 'descuento' => $descuento, 'total' => bcsub($subtotal, $descuento, 2)]);
            Consecutivo::guardar($venta, 'numero', 'VEN');

            foreach ($productos as $id => $producto) {
                $venta->detalles()->create($lineas[$id]);
                $this->productos->mover($producto, TipoMovimiento::Venta, -(int) $lineas[$id]['cantidad'], $usuario, origen: $venta, observaciones: $venta->numero);
            }

            return $venta;
        });
    }

    /**
     * Devuelve las manillas al inventario con el costo que tenían al venderse.
     */
    public function anular(Venta $venta, User $usuario): void
    {
        DB::transaction(function () use ($venta, $usuario): void {
            $venta = Venta::lockForUpdate()->findOrFail($venta->id);

            if ($venta->estado !== EstadoOperacion::Confirmada) {
                throw new OperacionInvalida('Esta venta ya está anulada.');
            }

            foreach ($venta->detalles()->with('productoTerminado')->orderBy('producto_terminado_id')->get() as $detalle) {
                $this->productos->mover($detalle->productoTerminado, TipoMovimiento::Anulacion, $detalle->cantidad, $usuario, $detalle->costo_unitario, $venta, $venta->numero);
            }

            $venta->update(['estado' => EstadoOperacion::Anulada]);
        });
    }
}
