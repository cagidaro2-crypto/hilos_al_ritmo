@use('App\Support\Formato')

<x-layouts.app titulo="Gastos">
    <x-encabezado titulo="Gastos" descripcion="Empaques, transporte, servicios y demás. Las compras de materiales no van aquí porque ya cuentan en el costo de las manillas.">
        <x-slot:acciones><x-boton :href="route('gastos.create')" icono="plus">Nuevo gasto</x-boton></x-slot:acciones>
    </x-encabezado>

    <x-pestanas :enlaces="['Gastos' => 'gastos.index', 'Categorías de gasto' => 'categorias-gasto.index']" />

    <form method="GET" class="grid items-end gap-3 sm:grid-cols-2 lg:grid-cols-[repeat(4,minmax(0,1fr))_auto]">
        <x-campo nombre="buscar" tipo="search" etiqueta="Buscar" :valor="request('buscar')" placeholder="Descripción" />
        <x-campo nombre="categoria" etiqueta="Categoría" :valor="request('categoria')" :opciones="$categorias" vacia="Todas" />
        <x-campo nombre="desde" tipo="date" etiqueta="Desde" :valor="request('desde')" />
        <x-campo nombre="hasta" tipo="date" etiqueta="Hasta" :valor="request('hasta')" />
        <x-boton type="submit" variante="secundario" icono="search">Filtrar</x-boton>
    </form>

    @if ($gastos->isEmpty())
        <x-vacio titulo="No hay gastos para mostrar" icono="receipt">Registra el primero o cambia los filtros.</x-vacio>
    @else
        <p class="text-sm">Total de esta lista: <strong class="text-tinta tabular-nums">{{ Formato::dinero($total) }}</strong></p>
        <x-tabla :columnas="['Descripción', 'Categoría', 'Fecha', 'Responsable', 'Valor', 'Acciones']" descripcion="Gastos">
            @foreach ($gastos as $gasto)
                <tr>
                    <td class="font-medium text-tinta">{{ $gasto->descripcion }}</td>
                    <td>{{ $gasto->categoria->nombre }}</td>
                    <td class="whitespace-nowrap">{{ $gasto->fecha->translatedFormat('j M Y') }}</td>
                    <td>{{ $gasto->usuario->name }}</td>
                    <td class="whitespace-nowrap tabular-nums">{{ Formato::dinero($gasto->valor) }}</td>
                    <td><x-acciones :modelo="$gasto" ruta="gastos" :nombre="$gasto->descripcion" /></td>
                </tr>
            @endforeach
        </x-tabla>
        {{ $gastos->links() }}
    @endif
</x-layouts.app>
