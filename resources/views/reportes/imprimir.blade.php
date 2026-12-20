@use('App\Support\TablaReporte')
@php($totales = $tabla->totales())
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $reporte->titulo() }} {{ now()->toDateString() }}</title>
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>@page { size: A4 {{ count($tabla->columnas) > 6 ? 'landscape' : 'portrait' }}; margin: 14mm; }</style>
    </head>
    <body class="bg-white p-6 font-sans text-zinc-900 print:p-0">
        <header class="mb-5 flex items-end justify-between gap-4 border-b-2 border-lila-700 pb-3">
            <div>
                <p class="text-sm font-medium text-lila-700">{{ config('app.name') }}</p>
                <h1 class="font-titulo text-2xl font-bold text-lila-950">{{ $reporte->titulo() }}</h1>
                <p class="text-sm">{{ $detalle }}@if (request('buscar')). Búsqueda: {{ request('buscar') }}@endif</p>
            </div>
            <x-boton data-imprimir-boton icono="printer" class="print:hidden">Guardar PDF o imprimir</x-boton>
        </header>
        <table class="w-full text-left text-xs [&_td]:px-2 [&_td]:py-1.5 [&_th]:px-2 [&_th]:py-1.5">
            <thead class="border-b border-zinc-400">
                <tr>@foreach ($tabla->columnas as $columna)<th scope="col">{{ $columna['etiqueta'] }}</th>@endforeach</tr>
            </thead>
            <tbody class="divide-y divide-zinc-200">
                @forelse ($tabla->filas as $fila)
                    <tr class="break-inside-avoid">@foreach ($fila as $indice => $valor)<td class="tabular-nums">{{ TablaReporte::mostrar($valor, $tabla->columnas[$indice]['tipo']) }}</td>@endforeach</tr>
                @empty
                    <tr><td colspan="{{ count($tabla->columnas) }}">No hay datos para estas fechas.</td></tr>
                @endforelse
                @if ($tabla->filas !== [] && array_filter($totales, fn ($total) => $total !== null))
                    <tr class="border-t-2 border-zinc-400 font-bold">@foreach ($totales as $indice => $total)<td class="tabular-nums">{{ $indice === 0 && $total === null ? 'Total' : TablaReporte::mostrar($total, $tabla->columnas[$indice]['tipo']) }}</td>@endforeach</tr>
                @endif
            </tbody>
        </table>
    </body>
</html>
