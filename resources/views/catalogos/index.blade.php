<x-layouts.app :titulo="$titulo">
    <x-encabezado :titulo="$titulo" :descripcion="$descripcion">
        <x-slot:acciones><x-boton :href="route($ruta.'.create')" icono="plus">Agregar</x-boton></x-slot:acciones>
    </x-encabezado>

    <x-pestanas :enlaces="$pestanas" />

    @if ($registros->isEmpty())
        <x-vacio titulo="Todavía no hay registros">Crea el primero con el botón de arriba.</x-vacio>
    @else
        <x-tabla :columnas="['Nombre', 'En uso', ...($conEstado ? ['Estado'] : []), 'Acciones']" :descripcion="$titulo">
            @foreach ($registros as $registro)
                <tr>
                    <td class="font-medium text-tinta">{{ $registro->nombre }}</td>
                    <td>{{ $registro->usos }}</td>
                    @if ($conEstado)
                        <td><x-insignia :tipo="$registro->activo ? 'exito' : 'neutro'">{{ $registro->activo ? 'Activo' : 'Inactivo' }}</x-insignia></td>
                    @endif
                    <td><x-acciones :modelo="$registro" :ruta="$ruta" /></td>
                </tr>
            @endforeach
        </x-tabla>
        {{ $registros->links() }}
    @endif
</x-layouts.app>
