@use('App\Enums\EstadoOperacion')
@use('App\Support\Formato')

<x-layouts.app :titulo="'Producción '.$produccion->numero">
    <x-encabezado :titulo="'Producción '.$produccion->numero" :descripcion="$produccion->diseno->nombre.', '.$produccion->fecha->translatedFormat('j \d\e F \d\e Y, g:i a')">
        @if ($produccion->estado === EstadoOperacion::Confirmada)
            <x-slot:acciones>
                <x-boton-accion :ruta="route('producciones.anular', $produccion)" confirmar="Las manillas saldrán de productos terminados y los materiales volverán al inventario.">Anular producción</x-boton-accion>
            </x-slot:acciones>
        @endif
    </x-encabezado>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-estadistica etiqueta="Manillas" :valor="Formato::numero($produccion->cantidad)" icono="package" :detalle="$produccion->estado->name" />
        @can('ganancias')
            <x-estadistica etiqueta="Costo de materiales" :valor="Formato::dinero($produccion->costo_materiales)" icono="boxes" />
            <x-estadistica etiqueta="Costo adicional" :valor="Formato::dinero($produccion->costo_adicional)" icono="receipt" />
            <x-estadistica etiqueta="Costo por manilla" :valor="Formato::dinero($produccion->costo_unitario)" icono="gem" />
        @endcan
    </div>

    <x-tabla :columnas="['Material', 'Consumo', ...(auth()->user()->can('ganancias') ? ['Costo'] : [])]" descripcion="Materiales consumidos">
        @foreach ($produccion->detalles as $detalle)
            <tr>
                <td class="font-medium text-tinta">{{ $detalle->material->nombre }}</td>
                <td class="whitespace-nowrap">{{ $detalle->material->conUnidad($detalle->cantidad) }}</td>
                @can('ganancias')
                    <td class="tabular-nums">{{ Formato::dinero($detalle->subtotal) }}</td>
                @endcan
            </tr>
        @endforeach
    </x-tabla>

    <x-tarjeta titulo="Registro"><x-ficha :datos="['Responsable' => $produccion->usuario->name, 'Observaciones' => $produccion->observaciones]" /></x-tarjeta>
</x-layouts.app>
