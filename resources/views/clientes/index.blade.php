<x-layouts.app titulo="Clientes">
    <x-encabezado titulo="Clientes" descripcion="Quién compra tus manillas.">
        <x-slot:acciones>
            <x-boton :href="route('clientes.create')" icono="plus">Nuevo cliente</x-boton>
        </x-slot:acciones>
    </x-encabezado>

    <form method="GET" class="flex max-w-xl items-end gap-2">
        <div class="flex-1"><x-campo nombre="buscar" tipo="search" etiqueta="Buscar" :valor="request('buscar')" placeholder="Nombre, teléfono o correo" /></div>
        <x-boton type="submit" variante="secundario" icono="search">Buscar</x-boton>
    </form>

    @if ($clientes->isEmpty())
        <x-vacio titulo="No hay registros para mostrar">Crea el primero o cambia la búsqueda.</x-vacio>
    @else
        <x-tabla :columnas="['Nombre', 'Teléfono', 'Correo', 'Compras', 'Acciones']" descripcion="Clientes">
            @foreach ($clientes as $cliente)
                <tr>
                    <td><a href="{{ route('clientes.show', $cliente) }}" class="font-medium text-enlace underline underline-offset-2">{{ $cliente->nombre }}</a></td>
                    <td>{{ $cliente->telefono ?? 'Sin teléfono' }}</td>
                    <td>{{ $cliente->correo ?? 'Sin correo' }}</td>
                    <td>{{ $cliente->ventas_count }}</td>
                    <td><x-acciones :modelo="$cliente" ruta="clientes" /></td>
                </tr>
            @endforeach
        </x-tabla>
        {{ $clientes->links() }}
    @endif
</x-layouts.app>
