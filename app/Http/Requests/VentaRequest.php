<?php

namespace App\Http\Requests;

use App\Enums\EstadoRegistro;
use App\Models\ProductoTerminado;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class VentaRequest extends FormRequest
{
    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'cliente_id' => ['required', 'integer', Rule::exists('clientes', 'id')],
            'metodo_pago_id' => ['required', 'integer', Rule::exists('metodos_pago', 'id')->where('activo', 1)],
            'observaciones' => ['nullable', 'string', 'max:2000'],
            'detalles' => ['required', 'array', 'min:1', 'max:100'],
            'detalles.*.producto_terminado_id' => ['required', 'integer', 'distinct', Rule::exists('productos_terminados', 'id')->where('estado', EstadoRegistro::Activo->value)],
            'detalles.*.cantidad' => ['required', 'integer', 'min:1', 'max:100000'],
            'detalles.*.precio_unitario' => ['required', 'decimal:0,2', 'min:0', 'max:999999999'],
            'detalles.*.descuento' => ['nullable', 'decimal:0,2', 'min:0', 'max:999999999'],
        ];
    }

    /**
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $productos = ProductoTerminado::findMany(array_column($this->input('detalles'), 'producto_terminado_id'))->keyBy('id');
                $puedeRebajar = $this->user()->can('descuentos');

                foreach ($this->input('detalles') as $indice => $detalle) {
                    $producto = $productos[$detalle['producto_terminado_id']];
                    $descuento = (string) ($detalle['descuento'] ?? '0');

                    if ($producto->existencia < (int) $detalle['cantidad']) {
                        $validator->errors()->add("detalles.{$indice}.cantidad", "Solo hay {$producto->existencia}.");
                    }

                    if (bccomp($descuento, bcmul((string) $detalle['precio_unitario'], (string) $detalle['cantidad'], 2), 2) > 0) {
                        $validator->errors()->add("detalles.{$indice}.descuento", 'El descuento es mayor que el valor.');
                    }

                    // Bajar el precio también es un descuento, así que pide el mismo permiso.
                    if (! $puedeRebajar && bccomp((string) $detalle['precio_unitario'], $producto->precio_venta, 2) < 0) {
                        $validator->errors()->add("detalles.{$indice}.precio_unitario", 'No tienes permiso para vender por debajo del precio.');
                    }

                    if (! $puedeRebajar && bccomp($descuento, '0', 2) > 0) {
                        $validator->errors()->add("detalles.{$indice}.descuento", 'No tienes permiso para aplicar descuentos.');
                    }
                }
            },
        ];
    }
}
