@use('App\Enums\EstadoOperacion')
@use('App\Support\Formato')

<x-layouts.app :titulo="'Compra '.$compra->numero">
    <x-encabezado :titulo="'Compra '.$compra->numero" :descripcion="$compra->proveedor->nombre.', '.$compra->fecha->translatedFormat('j \d\e F \d\e Y')">
        <x-slot:acciones>
            @if ($compra->estado === EstadoOperacion::Borrador)
                <x-boton-accion :ruta="route('compras.destroy', $compra)" metodo="DELETE" confirmar="Vas a eliminar este borrador. El inventario no cambia.">Eliminar</x-boton-accion>
                <x-boton :href="route('compras.edit', $compra)" variante="secundario" icono="pencil">Editar</x-boton>
                <x-boton-accion :ruta="route('compras.confirmar', $compra)" variante="primario" confirmar="Los materiales entrarán al inventario y la compra ya no se podrá editar.">Confirmar compra</x-boton-accion>
            @elseif ($compra->estado === EstadoOperacion::Confirmada)
                <x-boton-accion :ruta="route('compras.anular', $compra)" confirmar="Los materiales de esta compra saldrán del inventario. La compra quedará en el historial como anulada.">Anular compra</x-boton-accion>
            @endif
        </x-slot:acciones>
    </x-encabezado>

    <div class="grid gap-4 sm:grid-cols-3">
        <x-estadistica etiqueta="Total" :valor="Formato::dinero($compra->total)" icono="receipt" />
        <x-estadistica etiqueta="Estado" :valor="$compra->estado->name" icono="clipboard-list" />
        <x-estadistica etiqueta="Registrada por" :valor="$compra->usuario->name" icono="users" />
    </div>

    <x-tabla :columnas="['Material', 'Cantidad', 'Entra al inventario', 'Precio', 'Subtotal']" descripcion="Materiales de la compra">
        @foreach ($compra->detalles as $detalle)
            <tr>
                <td class="font-medium text-tinta">{{ $detalle->material->nombre }}</td>
                <td class="whitespace-nowrap">{{ Formato::numero($detalle->cantidad) }} {{ mb_strtolower($detalle->unidad->etiqueta()) }}</td>
                <td class="whitespace-nowrap">{{ $detalle->material->conUnidad($detalle->cantidad_base) }}</td>
                <td class="whitespace-nowrap">{{ Formato::dinero($detalle->precio_unitario) }} por {{ $detalle->unidad->singular() }}</td>
                <td class="whitespace-nowrap tabular-nums">{{ Formato::dinero($detalle->subtotal) }}</td>
            </tr>
        @endforeach
    </x-tabla>

    @if ($compra->observaciones)
        <x-tarjeta titulo="Observaciones"><p class="text-sm whitespace-pre-line">{{ $compra->observaciones }}</p></x-tarjeta>
    @endif
</x-layouts.app>
