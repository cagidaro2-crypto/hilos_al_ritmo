@use('App\Enums\EstadoRegistro')
@use('App\Support\Formato')

<x-layouts.app titulo="Diseños">
    <x-encabezado titulo="Diseños" descripcion="La receta de cada manilla: sus hilos, medidas y fotos.">
        <x-slot:acciones><x-boton :href="route('disenos.create')" icono="plus">Nuevo diseño</x-boton></x-slot:acciones>
    </x-encabezado>

    <x-pestanas :enlaces="['Diseños' => 'disenos.index', 'Categorías de diseño' => 'categorias-diseno.index']" />

    <form method="GET" class="grid items-end gap-3 sm:grid-cols-2 lg:grid-cols-[repeat(3,minmax(0,1fr))_auto]">
        <x-campo nombre="buscar" tipo="search" etiqueta="Buscar" :valor="request('buscar')" placeholder="Código, nombre o técnica" />
        <x-campo nombre="categoria" etiqueta="Categoría" :valor="request('categoria')" :opciones="$categorias" vacia="Todas" />
        <x-campo nombre="estado" etiqueta="Estado" :valor="request('estado')" :opciones="['activo' => 'Activo', 'inactivo' => 'Inactivo']" vacia="Todos" />
        <x-boton type="submit" variante="secundario" icono="search">Filtrar</x-boton>
    </form>

    @if ($disenos->isEmpty())
        <x-vacio titulo="No hay diseños para mostrar" icono="gem">Crea el primero o cambia los filtros.</x-vacio>
    @else
        <ul class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @foreach ($disenos as $diseno)
                <li class="relative flex flex-col overflow-hidden rounded-xl border border-borde bg-panel hover:border-acento">
                    <x-portada :diseno="$diseno" />
                    <div class="flex flex-1 flex-col gap-3 p-4">
                        <div>
                            <h2 class="font-titulo text-lg leading-snug font-semibold text-tinta">
                                <a href="{{ route('disenos.show', $diseno) }}" class="break-words after:absolute after:inset-0">{{ $diseno->nombre }}</a>
                            </h2>
                            <p class="text-sm text-suave">{{ $diseno->codigo }}, {{ $diseno->categoria->nombre }}</p>
                        </div>
                        <div class="flex flex-wrap gap-1.5">
                            @foreach ($diseno->materiales->pluck('material.color')->filter()->unique('id') as $color)
                                <span title="{{ $color->nombre }}" class="size-5 rounded-full border border-borde-campo" style="background-color: {{ $color->codigo_hex }}"><span class="sr-only">{{ $color->nombre }}</span></span>
                            @endforeach
                        </div>
                        <div class="mt-auto flex items-center justify-between gap-2 border-t border-linea pt-2">
                            <div class="text-sm">
                                <p class="font-medium text-tinta">{{ Formato::dinero($diseno->precio_sugerido) }}</p>
                                @can('ganancias')
                                    <p class="text-suave">Cuesta {{ Formato::dinero($servicio->costoEstimado($diseno)) }}</p>
                                @endcan
                                @if ($diseno->estado === EstadoRegistro::Inactivo)
                                    <x-insignia>Inactivo</x-insignia>
                                @endif
                            </div>
                            <div class="relative z-[1]"><x-acciones :modelo="$diseno" ruta="disenos" /></div>
                        </div>
                    </div>
                </li>
            @endforeach
        </ul>
        {{ $disenos->links() }}
    @endif
</x-layouts.app>
