@props(['titulo', 'datos', 'formato' => 'numero', 'unidad' => '', 'horizontal' => false, 'vacio'])

@php
    use App\Support\Formato;

    $mostrar = fn (float $valor): string => $formato === 'dinero' ? Formato::dinero($valor) : trim(Formato::numero($valor).' '.$unidad);
    $maximo = max([0, ...array_column($datos, 'valor')]);
    $hayDatos = $maximo > 0;

    // Tope redondo (1, 2, 4, 5 u 8 por potencia de 10) para que el eje sea fácil de leer.
    $potencia = $hayDatos ? 10 ** floor(log10($maximo)) : 1;
    $tope = collect([1, 2, 4, 5, 8, 10])->map(fn ($paso) => $paso * $potencia)->first(fn ($paso) => $paso >= $maximo, $maximo);
@endphp

<x-tarjeta :titulo="$titulo" {{ $attributes }}>
    @if (! $hayDatos)
        <p class="flex min-h-40 items-center justify-center text-center text-sm text-suave">{{ $vacio }}</p>
    @elseif ($horizontal)
        <ul class="flex flex-col gap-3">
            @foreach ($datos as $dato)
                <li class="grid grid-cols-[minmax(0,1fr)_auto] gap-x-3 gap-y-1 text-sm">
                    <span class="truncate">{{ $dato['etiqueta'] }}</span>
                    <span class="font-medium text-tinta tabular-nums">{{ $mostrar($dato['valor']) }}</span>
                    <span class="col-span-2 h-2.5 rounded-r bg-barra" style="width: {{ round($dato['valor'] / $maximo * 100, 2) }}%"></span>
                </li>
            @endforeach
        </ul>
    @else
        <div class="grid grid-cols-[auto_minmax(0,1fr)] gap-x-3 pt-6" aria-hidden="true">
            <div class="flex h-44 flex-col justify-between text-right text-xs text-suave tabular-nums">
                @foreach ([$tope, $tope / 2, 0] as $marca)
                    <span class="-translate-y-1/2 last:translate-y-1/2">{{ $formato === 'dinero' ? Formato::dinero($marca) : Formato::numero($marca) }}</span>
                @endforeach
            </div>
            <div class="relative flex h-44 items-end border-b border-borde-campo">
                <span class="absolute inset-x-0 top-0 border-t border-linea"></span>
                <span class="absolute inset-x-0 top-1/2 border-t border-linea"></span>
                @foreach ($datos as $dato)
                    <div class="group relative flex h-full flex-1 items-end justify-center">
                        <span class="w-full max-w-6 rounded-t bg-barra group-hover:bg-boton-fuerte" style="height: {{ round($dato['valor'] / $tope * 100, 2) }}%"></span>
                        <span class="pointer-events-none absolute bottom-full z-10 hidden rounded-md bg-lila-950 px-2 py-1 text-xs whitespace-nowrap text-white group-hover:block">{{ $dato['etiqueta'] }}: {{ $mostrar($dato['valor']) }}</span>
                    </div>
                @endforeach
            </div>
            <span></span>
            <div class="flex pt-2 text-xs text-suave">
                @foreach ($datos as $dato)
                    <span class="flex-1 text-center">{{ $dato['etiqueta'] }}</span>
                @endforeach
            </div>
        </div>
        <details class="text-sm">
            <summary class="cursor-pointer text-enlace">Ver datos</summary>
            <table class="mt-2 w-full">
                <caption class="sr-only">{{ $titulo }}</caption>
                @foreach ($datos as $dato)
                    <tr class="border-t border-linea">
                        <th scope="row" class="py-1.5 text-left font-normal">{{ $dato['etiqueta'] }}</th>
                        <td class="py-1.5 text-right tabular-nums">{{ $mostrar($dato['valor']) }}</td>
                    </tr>
                @endforeach
            </table>
        </details>
    @endif
</x-tarjeta>
