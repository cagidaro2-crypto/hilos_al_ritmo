@use('App\Support\Formato')

<x-layouts.app titulo="Compras">
    <x-encabezado titulo="Compras" descripcion="Al confirmar una compra, sus materiales entran al inventario.">
        <x-slot:acciones><x-boton :href="route('compras.create')" icono="plus">Nueva compra</x-boton></x-slot:acciones>
    </x-encabezado>

    <form method="GET" class="grid max-w-3xl items-end gap-3 sm:grid-cols-[minmax(0,2fr)_minmax(0,1fr)_auto]">
        <x-campo nombre="buscar" tipo="search" etiqueta="Buscar" :valor="request('buscar')" placeholder="Número o proveedor" />
        <x-campo nombre="estado" etiqueta="Estado" :valor="request('estado')" :opciones="['borrador' => 'Borrador', 'confirmada' => 'Confirmada', 'anulada' => 'Anulada']" vacia="Todos" />
        <x-boton type="submit" variante="secundario" icono="search">Filtrar</x-boton>
    </form>

    @if ($compras->isEmpty())
        <x-vacio titulo="No hay compras para mostrar" icono="shopping-cart">Registra la primera o cambia los filtros.</x-vacio>
    @else
        <x-tabla :columnas="['Compra', 'Fecha', 'Proveedor', 'Materiales', 'Estado', 'Total']" descripcion="Compras">
            @foreach ($compras as $compra)
                <tr>
                    <td><a href="{{ route('compras.show', $compra) }}" class="font-medium text-enlace underline underline-offset-2">{{ $compra->numero }}</a></td>
                    <td class="whitespace-nowrap">{{ $compra->fecha->translatedFormat('j M Y') }}</td>
                    <td>{{ $compra->proveedor->nombre }}</td>
                    <td>{{ $compra->detalles_count }}</td>
                    <td><x-insignia :tipo="$compra->estado->insignia()">{{ $compra->estado->name }}</x-insignia></td>
                    <td class="whitespace-nowrap tabular-nums">{{ Formato::dinero($compra->total) }}</td>
                </tr>
            @endforeach
        </x-tabla>
        {{ $compras->links() }}
    @endif
</x-layouts.app>
