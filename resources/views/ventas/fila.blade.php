@php($rebaja = auth()->user()->can('descuentos'))
<div class="col-span-2 sm:col-span-12"><x-campo nombre="detalles[{{ $indice }}][producto_terminado_id]" etiqueta="Manilla" :valor="$fila['producto_terminado_id'] ?? null" :opciones="$productos" data-llena required /></div>
<div class="sm:col-span-4"><x-campo nombre="detalles[{{ $indice }}][cantidad]" tipo="number" step="1" min="1" etiqueta="Cantidad" :valor="$fila['cantidad'] ?? 1" required /></div>
<div @class(['sm:col-span-4' => $rebaja, 'sm:col-span-8' => ! $rebaja])><x-campo nombre="detalles[{{ $indice }}][precio_unitario]" tipo="number" step="0.01" min="0" etiqueta="Precio" :valor="$fila['precio_unitario'] ?? null" required /></div>
@if ($rebaja)
    <div class="col-span-2 sm:col-span-4"><x-campo nombre="detalles[{{ $indice }}][descuento]" tipo="number" step="0.01" min="0" etiqueta="Descuento en pesos" :valor="$fila['descuento'] ?? null" /></div>
@endif
