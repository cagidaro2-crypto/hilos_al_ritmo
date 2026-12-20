<div class="col-span-2 sm:col-span-6"><x-campo nombre="materiales[{{ $indice }}][material_id]" etiqueta="Material" :valor="$fila['material_id'] ?? null" :opciones="$materiales" data-llena required /></div>
<div class="sm:col-span-3"><x-campo nombre="materiales[{{ $indice }}][cantidad]" tipo="number" step="1" min="1" etiqueta="Hebras o piezas" :valor="$fila['cantidad'] ?? null" required /></div>
<div class="sm:col-span-3"><x-campo nombre="materiales[{{ $indice }}][medida]" tipo="number" step="0.01" min="0.01" etiqueta="cm por hebra" :valor="$fila['medida'] ?? null" /></div>
