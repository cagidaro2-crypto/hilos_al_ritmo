@use('App\Support\Formato')

<x-layouts.app titulo="Ventas">
    <x-encabezado titulo="Ventas" descripcion="Cada venta descuenta las manillas terminadas.">
        <x-slot:acciones><x-boton :href="route('ventas.create')" icono="plus">Nueva venta</x-boton></x-slot:acciones>
    </x-encabezado>

    <x-pestanas :enlaces="['Ventas' => 'ventas.index', 'Métodos de pago' => 'metodos-pago.index']" />

    <form method="GET" class="grid items-end gap-3 sm:grid-cols-2 lg:grid-cols-[repeat(3,minmax(0,1fr))_auto]">
        <x-campo nombre="buscar" tipo="search" etiqueta="Buscar" :valor="request('buscar')" placeholder="Número o cliente" />
        <x-campo nombre="metodo" etiqueta="Método de pago" :valor="request('metodo')" :opciones="$metodos" vacia="Todos" />
        <x-campo nombre="estado" etiqueta="Estado" :valor="request('estado')" :opciones="['confirmada' => 'Confirmada', 'anulada' => 'Anulada']" vacia="Todos" />
        <x-boton type="submit" variante="secundario" icono="search">Filtrar</x-boton>
    </form>

    @if ($ventas->isEmpty())
        <x-vacio titulo="No hay ventas para mostrar" icono="shopping-bag">Para vender necesitas manillas disponibles y un cliente registrado.</x-vacio>
    @else
        <x-tabla :columnas="['Venta', 'Fecha', 'Cliente', 'Manillas', 'Pago', 'Estado', 'Total']" descripcion="Ventas">
            @foreach ($ventas as $venta)
                <tr>
                    <td><a href="{{ route('ventas.show', $venta) }}" class="font-medium text-enlace underline underline-offset-2">{{ $venta->numero }}</a></td>
                    <td class="whitespace-nowrap">{{ $venta->fecha->translatedFormat('j M Y, g:i a') }}</td>
                    <td>{{ $venta->cliente->nombre }}</td>
                    <td>{{ $venta->manillas }}</td>
                    <td>{{ $venta->metodoPago->nombre }}</td>
                    <td><x-insignia :tipo="$venta->estado->insignia()">{{ $venta->estado->name }}</x-insignia></td>
                    <td class="whitespace-nowrap tabular-nums">{{ Formato::dinero($venta->total) }}</td>
                </tr>
            @endforeach
        </x-tabla>
        {{ $ventas->links() }}
    @endif
</x-layouts.app>
