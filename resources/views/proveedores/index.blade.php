<x-layouts.app titulo="Proveedores">
    <x-encabezado titulo="Proveedores" descripcion="A quién le compras los materiales.">
        <x-slot:acciones>
            <x-boton :href="route('proveedores.create')" icono="plus">Nuevo proveedor</x-boton>
        </x-slot:acciones>
    </x-encabezado>

    <form method="GET" class="flex max-w-xl items-end gap-2">
        <div class="flex-1"><x-campo nombre="buscar" tipo="search" etiqueta="Buscar" :valor="request('buscar')" placeholder="Nombre, empresa o teléfono" /></div>
        <x-boton type="submit" variante="secundario" icono="search">Buscar</x-boton>
    </form>

    @if ($proveedores->isEmpty())
        <x-vacio titulo="No hay registros para mostrar">Crea el primero o cambia la búsqueda.</x-vacio>
    @else
        <x-tabla :columnas="['Nombre', 'Empresa', 'Teléfono', 'Materiales', 'Acciones']" descripcion="Proveedores">
            @foreach ($proveedores as $proveedor)
                <tr>
                    <td><a href="{{ route('proveedores.show', $proveedor) }}" class="font-medium text-enlace underline underline-offset-2">{{ $proveedor->nombre }}</a></td>
                    <td>{{ $proveedor->empresa ?? 'Sin empresa' }}</td>
                    <td>{{ $proveedor->telefono ?? 'Sin teléfono' }}</td>
                    <td>{{ $proveedor->materiales_count }}</td>
                    <td><x-acciones :modelo="$proveedor" ruta="proveedores" /></td>
                </tr>
            @endforeach
        </x-tabla>
        {{ $proveedores->links() }}
    @endif
</x-layouts.app>
