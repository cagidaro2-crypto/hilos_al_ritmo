<x-layouts.app titulo="Colores">
    <x-encabezado titulo="Colores" descripcion="Los colores de tus hilos y accesorios.">
        <x-slot:acciones>
            <x-boton :href="route('colores.create')" icono="plus">Nuevo color</x-boton>
        </x-slot:acciones>
    </x-encabezado>

    @if ($colores->isEmpty())
        <x-vacio titulo="Todavía no hay registros">Crea el primero con el botón de arriba.</x-vacio>
    @else
        <x-tabla :columnas="['Color', 'Materiales', 'Acciones']" descripcion="Colores">
            @foreach ($colores as $color)
                <tr>
                    <td><x-muestra-color :color="$color" /></td>
                    <td>{{ $color->materiales_count }}</td>
                    <td><x-acciones :modelo="$color" ruta="colores" /></td>
                </tr>
            @endforeach
        </x-tabla>
        {{ $colores->links() }}
    @endif
</x-layouts.app>
