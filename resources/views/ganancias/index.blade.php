@use('App\Support\Formato')

<x-layouts.app titulo="Ganancias">
    <x-encabezado titulo="Ganancias" :descripcion="'Resultado del '.$periodo->texto()" />

    <form method="GET" class="grid max-w-2xl items-end gap-3 sm:grid-cols-[repeat(2,minmax(0,1fr))_auto]">
        <x-filtro-fechas :periodo="$periodo" />
        <x-boton type="submit" variante="secundario" icono="search">Consultar</x-boton>
    </form>

    <x-tarjeta titulo="De los ingresos a la ganancia" class="max-w-2xl">
        <dl class="flex flex-col gap-3 text-sm [&>div]:flex [&>div]:items-baseline [&>div]:justify-between [&>div]:gap-4 [&_dd]:tabular-nums">
            <div><dt>Ingresos por {{ $resumen['ventas'] }} {{ $resumen['ventas'] === 1 ? 'venta' : 'ventas' }}</dt><dd>{{ Formato::dinero($resumen['ingresos']) }}</dd></div>
            <div><dt>Menos: costo de las manillas vendidas</dt><dd>{{ Formato::dinero($resumen['costo']) }}</dd></div>
            <div class="border-t border-borde pt-3 font-medium text-tinta"><dt>Ganancia bruta</dt><dd>{{ Formato::dinero($resumen['bruta']) }}</dd></div>
            <div><dt>Menos: gastos operativos</dt><dd>{{ Formato::dinero($resumen['gastos']) }}</dd></div>
            <div class="border-t border-borde-fuerte pt-3 text-tinta"><dt class="text-base font-medium">Ganancia neta</dt><dd class="font-titulo text-2xl font-bold">{{ Formato::dinero($resumen['neta']) }}</dd></div>
        </dl>
        <p class="text-sm text-suave">El costo es el que tenía cada manilla el día de la venta. No cambia si después sube el precio de los hilos.</p>
    </x-tarjeta>

    <section class="flex flex-col gap-4">
        <h2 class="font-titulo text-lg font-semibold text-tinta">Ganancia por manilla</h2>
        @if ($productos->isEmpty())
            <x-vacio titulo="No hubo ventas en estas fechas" icono="trending-up">Cambia las fechas o registra una venta.</x-vacio>
        @else
            <x-tabla :columnas="['Manilla', 'Vendidas', 'Ingresos', 'Costo', 'Ganancia bruta']" descripcion="Ganancia por manilla">
                @foreach ($productos as $producto)
                    <tr>
                        <td class="font-medium text-tinta">{{ $producto->nombre }}</td>
                        <td>{{ $producto->cantidad }}</td>
                        <td class="whitespace-nowrap tabular-nums">{{ Formato::dinero($producto->ingresos) }}</td>
                        <td class="whitespace-nowrap tabular-nums">{{ Formato::dinero($producto->costo) }}</td>
                        <td class="whitespace-nowrap tabular-nums">{{ Formato::dinero($producto->ganancia) }}</td>
                    </tr>
                @endforeach
            </x-tabla>
        @endif
    </section>
</x-layouts.app>
