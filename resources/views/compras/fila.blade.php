<div class="col-span-2 sm:col-span-12"><x-campo nombre="detalles[{{ $indice }}][material_id]" etiqueta="Material" :valor="$fila['material_id'] ?? null" :opciones="$materiales" data-llena required /></div>
<div class="sm:col-span-4"><x-campo nombre="detalles[{{ $indice }}][cantidad]" tipo="number" step="0.01" min="0.01" etiqueta="Cantidad" :valor="$fila['cantidad'] ?? null" required /></div>
<div class="sm:col-span-4"><x-campo nombre="detalles[{{ $indice }}][unidad]" etiqueta="Unidad" :valor="$fila['unidad'] ?? null" :opciones="$unidades" vacia="Elige" required /></div>
<div class="col-span-2 sm:col-span-4"><x-campo nombre="detalles[{{ $indice }}][precio_unitario]" tipo="number" step="0.01" min="0" etiqueta="Precio por unidad" :valor="$fila['precio_unitario'] ?? null" required /></div>
