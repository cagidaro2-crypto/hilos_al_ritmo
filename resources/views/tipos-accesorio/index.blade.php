<x-layouts.app titulo="Tipos de accesorio">
    <x-encabezado titulo="Tipos de accesorio" descripcion="Distinguen dijes, broches y otros adornos.">
        <x-slot:acciones>
            <x-boton :href="route('tipos-accesorio.create')" icono="plus">Nuevo tipo</x-boton>
        </x-slot:acciones>
    </x-encabezado>

    <x-pestanas :enlaces="['Categorías' => 'categorias.index', 'Tipos de accesorio' => 'tipos-accesorio.index']" />

    @if ($tipos->isEmpty())
        <x-vacio titulo="Todavía no hay registros">Crea el primero con el botón de arriba.</x-vacio>
    @else
        <x-tabla :columnas="['Nombre', 'Materiales', 'Acciones']" descripcion="Tipos de accesorio">
            @foreach ($tipos as $tipo)
                <tr>
                    <td><span class="font-medium text-tinta">{{ $tipo->nombre }}</span></td>
                    <td>{{ $tipo->materiales_count }}</td>
                    <td><x-acciones :modelo="$tipo" ruta="tipos-accesorio" /></td>
                </tr>
            @endforeach
        </x-tabla>
        {{ $tipos->links() }}
    @endif
</x-layouts.app>
