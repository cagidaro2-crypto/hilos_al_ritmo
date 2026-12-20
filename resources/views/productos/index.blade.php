@use('App\Support\Formato')

<x-layouts.app titulo="Productos terminados">
    <x-encabezado titulo="Productos terminados" descripcion="Las manillas listas para vender." />

    <form method="GET" class="grid max-w-3xl items-end gap-3 sm:grid-cols-[minmax(0,2fr)_minmax(0,1fr)_auto]">
        <x-campo nombre="buscar" tipo="search" etiqueta="Buscar" :valor="request('buscar')" placeholder="Código o nombre" />
        <x-campo nombre="existencia" etiqueta="Existencia" :valor="request('existencia')" :opciones="['con' => 'Disponibles', 'sin' => 'Agotadas']" vacia="Todas" />
        <x-boton type="submit" variante="secundario" icono="search">Filtrar</x-boton>
    </form>

    @if ($productos->isEmpty())
        <x-vacio titulo="No hay productos para mostrar" icono="package">Cada diseño que crees aparecerá aquí.</x-vacio>
    @else
        <ul class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @foreach ($productos as $producto)
                <li class="relative flex flex-col overflow-hidden rounded-xl border border-borde bg-panel hover:border-acento">
                    <x-portada :diseno="$producto->diseno" />
                    <div class="flex flex-1 flex-col gap-3 p-4">
                        <div>
                            <h2 class="font-titulo text-lg leading-snug font-semibold text-tinta">
                                <a href="{{ route('productos.show', $producto) }}" class="break-words after:absolute after:inset-0">{{ $producto->diseno->nombre }}</a>
                            </h2>
                            <p class="text-sm text-suave">{{ $producto->codigo }}, {{ $producto->diseno->categoria->nombre }}</p>
                        </div>
                        <div class="mt-auto flex items-center justify-between gap-2 border-t border-linea pt-3">
                            <p class="font-medium text-tinta">{{ Formato::dinero($producto->precio_venta) }}</p>
                            <x-insignia :tipo="$producto->existencia > 0 ? 'exito' : 'error'">{{ $producto->existencia > 0 ? $producto->existencia.($producto->existencia === 1 ? ' disponible' : ' disponibles') : 'Agotada' }}</x-insignia>
                        </div>
                    </div>
                </li>
            @endforeach
        </ul>
        {{ $productos->links() }}
    @endif
</x-layouts.app>
