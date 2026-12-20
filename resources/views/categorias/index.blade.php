<x-layouts.app titulo="Categorías">
    <x-encabezado titulo="Categorías" descripcion="Agrupan los materiales. Puedes crear todas las que necesites.">
        <x-slot:acciones>
            <x-boton :href="route('categorias.create')" icono="plus">Nueva categoría</x-boton>
        </x-slot:acciones>
    </x-encabezado>

    <x-pestanas :enlaces="['Categorías' => 'categorias.index', 'Tipos de accesorio' => 'tipos-accesorio.index']" />

    @if ($categorias->isEmpty())
        <x-vacio titulo="Todavía no hay registros">Crea el primero con el botón de arriba.</x-vacio>
    @else
        <x-tabla :columnas="['Nombre', 'Clasificación', 'Materiales', 'Acciones']" descripcion="Categorías">
            @foreach ($categorias as $categoria)
                <tr>
                    <td><span class="font-medium text-tinta">{{ $categoria->nombre }}</span></td>
                    <td>{{ $categoria->clasificacion->name }}</td>
                    <td>{{ $categoria->materiales_count }}</td>
                    <td><x-acciones :modelo="$categoria" ruta="categorias" /></td>
                </tr>
            @endforeach
        </x-tabla>
        {{ $categorias->links() }}
    @endif
</x-layouts.app>
