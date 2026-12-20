@use('App\Support\Formato')

<x-layouts.app titulo="Inicio">
    <x-encabezado titulo="Tu taller, hebra por hebra" descripcion="Así va Hilo al Ritmo hoy.">
        @if (Route::has('materiales.create') && auth()->user()->can('materiales'))
            <x-slot:acciones>
                <x-boton :href="route('materiales.create')" icono="plus">Nuevo material</x-boton>
            </x-slot:acciones>
        @endif
    </x-encabezado>

    @if ($finanzas)
        <section aria-label="Dinero" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <x-estadistica etiqueta="Ganancia neta" :valor="Formato::dinero($finanzas['neta'])" icono="trending-up" detalle="Ingresos menos costos y gastos" />
            <x-estadistica etiqueta="Ingresos por ventas" :valor="Formato::dinero($finanzas['ingresos'])" icono="shopping-bag" />
            <x-estadistica etiqueta="Gastos" :valor="Formato::dinero($finanzas['gastos'])" icono="receipt" />
            <x-estadistica etiqueta="Ventas realizadas" :valor="Formato::numero($finanzas['ventas'])" icono="clipboard-list" />
        </section>
    @endif

    @if ($materiales || $manillas)
        <section aria-label="Inventario" class="grid gap-6 lg:grid-cols-2">
            @if ($materiales)
                <x-tarjeta titulo="Materiales">
                    <dl class="grid grid-cols-2 gap-4 sm:grid-cols-4">
                        @foreach (['Total' => 'total', 'Con existencia' => 'disponibles', 'Stock bajo' => 'bajos', 'Agotados' => 'agotados'] as $etiqueta => $clave)
                            <div class="flex flex-col-reverse justify-end">
                                <dt class="text-sm text-suave">{{ $etiqueta }}</dt>
                                <dd class="font-titulo text-2xl font-bold text-tinta">{{ Formato::numero($materiales[$clave]) }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </x-tarjeta>
            @endif
            @if ($manillas)
                <x-tarjeta titulo="Manillas">
                    <dl class="grid grid-cols-3 gap-4">
                        @foreach (['Diseños' => 'disenos', 'Producidas' => 'producidas', 'Para vender' => 'disponibles'] as $etiqueta => $clave)
                            <div class="flex flex-col-reverse justify-end">
                                <dt class="text-sm text-suave">{{ $etiqueta }}</dt>
                                <dd class="font-titulo text-2xl font-bold text-tinta">{{ Formato::numero($manillas[$clave]) }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </x-tarjeta>
            @endif
        </section>
    @endif

    @if ($ventasPorMes !== null || $produccionPorMes !== null)
        <section aria-label="Últimos seis meses" class="grid items-start gap-6 lg:grid-cols-2 xl:grid-cols-3">
            @if ($ventasPorMes !== null)
                <x-grafica titulo="Ventas por mes" :datos="$ventasPorMes" formato="dinero" vacio="Aún no hay ventas en los últimos seis meses." />
            @endif
            @if ($produccionPorMes !== null)
                <x-grafica titulo="Manillas producidas por mes" :datos="$produccionPorMes" vacio="Aún no hay producción en los últimos seis meses." />
                <x-grafica titulo="Hilos más usados" :datos="$hilos" unidad="m" horizontal vacio="El consumo aparecerá al registrar la primera producción." />
            @endif
        </section>
    @endif

    <div class="grid items-start gap-6 lg:grid-cols-2">
        @if ($alertas !== null)
            <x-tarjeta titulo="Alertas de inventario">
                @forelse ($alertas as $material)
                    <div class="flex items-center justify-between gap-3 border-t border-linea pt-3 text-sm first-of-type:border-0 first-of-type:pt-0">
                        <span class="min-w-0">
                            <span class="block truncate font-medium text-tinta">{{ $material->nombre }}</span>
                            <span class="text-suave">Quedan {{ $material->conUnidad($material->existencia) }}; mínimo {{ $material->conUnidad($material->stock_minimo) }}</span>
                        </span>
                        <x-insignia :tipo="$material->estadoInventario()->insignia()">{{ $material->estadoInventario()->etiqueta() }}</x-insignia>
                    </div>
                @empty
                    <p class="text-sm text-suave">Ningún material está por debajo de su mínimo.</p>
                @endforelse
            </x-tarjeta>
        @endif

        @if ($movimientos !== null)
            <x-tarjeta titulo="Movimientos recientes">
                @forelse ($movimientos as $movimiento)
                    <div class="flex items-center justify-between gap-3 border-t border-linea pt-3 text-sm first-of-type:border-0 first-of-type:pt-0">
                        <span class="min-w-0">
                            <span class="block truncate font-medium text-tinta">{{ $movimiento->material->nombre }}</span>
                            <span class="text-suave">{{ $movimiento->tipo->etiqueta() }}, {{ $movimiento->fecha->translatedFormat('j M, g:i a') }}</span>
                        </span>
                        <x-cantidad :movimiento="$movimiento" :material="$movimiento->material" />
                    </div>
                @empty
                    <p class="text-sm text-suave">Las entradas y salidas de materiales aparecerán aquí.</p>
                @endforelse
            </x-tarjeta>
        @endif

        @if ($actividad)
            <x-tarjeta titulo="Actividad de este mes">
                <p class="text-sm">
                    {{ $actividad['compras'] }} {{ $actividad['compras'] === 1 ? 'compra' : 'compras' }},
                    {{ $actividad['producciones'] }} {{ $actividad['producciones'] === 1 ? 'producción' : 'producciones' }} y
                    {{ $actividad['ventas'] }} {{ $actividad['ventas'] === 1 ? 'venta' : 'ventas' }}.
                </p>
            </x-tarjeta>
        @endif
    </div>
</x-layouts.app>
