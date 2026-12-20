@use('App\Support\TablaReporte')

@php
    $parametros = [$reporte, ...request()->only(['desde', 'hasta', 'buscar'])];
    $totales = $tabla->totales();
@endphp

<x-layouts.app :titulo="$reporte->titulo()">
    <x-encabezado :titulo="$reporte->titulo()" :descripcion="$reporte->descripcion()">
        <x-slot:acciones>
            <x-boton :href="route('reportes.imprimir', $parametros)" variante="secundario" icono="printer" target="_blank">Guardar PDF</x-boton>
            <x-boton :href="route('reportes.excel', $parametros)" variante="secundario" icono="download">Excel</x-boton>
        </x-slot:acciones>
    </x-encabezado>

    <form method="GET" class="grid items-end gap-3 sm:grid-cols-2 lg:grid-cols-[repeat(3,minmax(0,1fr))_auto_auto]">
        <x-campo nombre="buscar" tipo="search" etiqueta="Buscar" :valor="request('buscar')" />
        @if ($reporte->usaFechas())
            <x-filtro-fechas :periodo="$periodo" />
        @endif
        <x-boton type="submit" variante="secundario" icono="search">Consultar</x-boton>
        <x-boton :href="route('reportes.index')" variante="secundario">Todos los reportes</x-boton>
    </form>

    @if ($tabla->filas === [])
        <x-vacio titulo="No hay datos para mostrar" icono="chart-column">Cambia las fechas o la búsqueda.</x-vacio>
    @else
        @if ($tabla->grafica && ! request('buscar'))
            <x-grafica :titulo="$tabla->grafica['titulo']" :datos="$tabla->grafica['datos']" :formato="$tabla->grafica['formato'] ?? 'numero'" :unidad="$tabla->grafica['unidad'] ?? ''" horizontal vacio="No hay datos para la gráfica." class="max-w-3xl" />
        @endif

        <p class="text-sm text-suave">{{ $filas->total() }} {{ $filas->total() === 1 ? 'registro' : 'registros' }}</p>

        <x-tabla :columnas="array_column($tabla->columnas, 'etiqueta')" :descripcion="$reporte->titulo()">
            @foreach ($filas as $fila)
                <tr>
                    @foreach ($fila as $indice => $valor)
                        <td @class(['whitespace-nowrap tabular-nums' => $tabla->columnas[$indice]['tipo'] !== 'texto'])>{{ TablaReporte::mostrar($valor, $tabla->columnas[$indice]['tipo']) }}</td>
                    @endforeach
                </tr>
            @endforeach
            @if (array_filter($totales, fn ($total) => $total !== null))
                <tr class="bg-realce-suave font-medium text-tinta">
                    @foreach ($totales as $indice => $total)
                        <td class="whitespace-nowrap tabular-nums">{{ $indice === 0 && $total === null ? 'Total' : TablaReporte::mostrar($total, $tabla->columnas[$indice]['tipo']) }}</td>
                    @endforeach
                </tr>
            @endif
        </x-tabla>
        {{ $filas->links() }}
    @endif
</x-layouts.app>
