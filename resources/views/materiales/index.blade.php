<x-layouts.app titulo="Materiales">
    <x-encabezado titulo="Materiales" descripcion="Hilos, cuentas y accesorios para elaborar las manillas.">
        <x-slot:acciones>
            <x-boton :href="route('materiales.create')" icono="plus">Nuevo material</x-boton>
        </x-slot:acciones>
    </x-encabezado>

    <form method="GET" class="grid items-end gap-3 sm:grid-cols-2 lg:grid-cols-[repeat(4,minmax(0,1fr))_auto]">
        <x-campo nombre="buscar" tipo="search" etiqueta="Buscar" :valor="request('buscar')" placeholder="Código o nombre" />
        <x-campo nombre="categoria" etiqueta="Categoría" :valor="request('categoria')" :opciones="$categorias" vacia="Todas" />
        <x-campo nombre="color" etiqueta="Color" :valor="request('color')" :opciones="$colores" vacia="Todos" />
        <x-campo nombre="estado" etiqueta="Estado" :valor="request('estado')" :opciones="$estados" vacia="Todos" />
        <div class="flex gap-2">
            <x-boton type="submit" variante="secundario" icono="search">Filtrar</x-boton>
            @if (request()->hasAny(['buscar', 'categoria', 'color', 'estado']))
                <x-boton :href="route('materiales.index')" variante="secundario">Limpiar</x-boton>
            @endif
        </div>
    </form>

    @if ($materiales->isEmpty())
        <x-vacio titulo="No hay materiales para mostrar" icono="boxes">Registra el primero o cambia los filtros.</x-vacio>
    @else
        <ul class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @foreach ($materiales as $material)
                <li class="flex"><x-tarjeta-material :material="$material" class="w-full" /></li>
            @endforeach
        </ul>
        {{ $materiales->links() }}
    @endif
</x-layouts.app>
