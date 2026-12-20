@use('App\Enums\EstadoOperacion')
@use('App\Support\Formato')

@php
    $verCostos = auth()->user()->can('ganancias');
    $costo = $venta->detalles->reduce(fn ($total, $detalle) => bcadd($total, bcmul($detalle->costo_unitario, (string) $detalle->cantidad, 6), 6), '0');
@endphp

<x-layouts.app :titulo="'Venta '.$venta->numero">
    <x-encabezado :titulo="'Venta '.$venta->numero" :descripcion="$venta->cliente->nombre.', '.$venta->fecha->translatedFormat('j \d\e F \d\e Y, g:i a')">
        @if ($venta->estado === EstadoOperacion::Confirmada)
            <x-slot:acciones>
                <x-boton-accion :ruta="route('ventas.anular', $venta)" confirmar="Las manillas volverán al inventario y la venta dejará de contar en los ingresos.">Anular venta</x-boton-accion>
            </x-slot:acciones>
        @endif
    </x-encabezado>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-estadistica etiqueta="Total" :valor="Formato::dinero($venta->total)" icono="shopping-bag" :detalle="$venta->estado->name" />
        <x-estadistica etiqueta="Descuento" :valor="Formato::dinero($venta->descuento)" icono="tags" />
        @if ($verCostos)
            <x-estadistica etiqueta="Costo de las manillas" :valor="Formato::dinero($costo)" icono="receipt" />
            <x-estadistica etiqueta="Ganancia bruta" :valor="Formato::dinero(bcsub($venta->total, $costo, 6))" icono="trending-up" />
        @endif
    </div>

    <x-tabla :columnas="['Manilla', 'Cantidad', 'Precio', 'Descuento', 'Subtotal']" descripcion="Manillas de la venta">
        @foreach ($venta->detalles as $detalle)
            <tr>
                <td class="font-medium text-tinta">{{ $detalle->productoTerminado->diseno->nombre }}</td>
                <td>{{ $detalle->cantidad }}</td>
                <td class="whitespace-nowrap tabular-nums">{{ Formato::dinero($detalle->precio_unitario) }}</td>
                <td class="whitespace-nowrap tabular-nums">{{ Formato::dinero($detalle->descuento) }}</td>
                <td class="whitespace-nowrap tabular-nums">{{ Formato::dinero($detalle->subtotal) }}</td>
            </tr>
        @endforeach
    </x-tabla>

    <x-tarjeta titulo="Registro"><x-ficha :datos="['Método de pago' => $venta->metodoPago->nombre, 'Responsable' => $venta->usuario->name, 'Observaciones' => $venta->observaciones]" /></x-tarjeta>
</x-layouts.app>
