@use('App\Support\Formato')

<x-layouts.app :titulo="$cliente->nombre">
    <x-encabezado :titulo="$cliente->nombre" :descripcion="'Cliente desde el '.$cliente->created_at->translatedFormat('j \d\e F \d\e Y')">
        <x-slot:acciones><x-boton :href="route('clientes.edit', $cliente)" icono="pencil">Editar</x-boton></x-slot:acciones>
    </x-encabezado>

    <x-contacto :persona="$cliente" />

    <section class="flex flex-col gap-4">
        <h2 class="font-titulo text-lg font-semibold text-tinta">Historial de compras</h2>
        @if ($ventas->isEmpty())
            <x-vacio titulo="Todavía no ha comprado" icono="shopping-bag">Sus compras aparecerán aquí al registrar ventas.</x-vacio>
        @else
            <x-tabla :columnas="['Venta', 'Fecha', 'Pago', 'Estado', 'Total']" descripcion="Historial de compras">
                @foreach ($ventas as $venta)
                    <tr>
                        <td>
                            @can('ventas')
                                <a href="{{ route('ventas.show', $venta) }}" class="font-medium text-enlace underline underline-offset-2">{{ $venta->numero }}</a>
                            @else
                                {{ $venta->numero }}
                            @endcan
                        </td>
                        <td>{{ $venta->fecha->translatedFormat('j M Y') }}</td>
                        <td>{{ $venta->metodoPago->nombre }}</td>
                        <td>{{ $venta->estado->name }}</td>
                        <td class="tabular-nums">{{ Formato::dinero($venta->total) }}</td>
                    </tr>
                @endforeach
            </x-tabla>
            {{ $ventas->links() }}
        @endif
    </section>
</x-layouts.app>
