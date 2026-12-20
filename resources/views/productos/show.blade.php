@use('App\Support\Formato')

<x-layouts.app :titulo="$producto->diseno->nombre">
    <x-encabezado :titulo="$producto->diseno->nombre" :descripcion="$producto->codigo.', '.$producto->diseno->categoria->nombre">
        <x-slot:acciones>
            <x-boton data-abrir-modal="ajuste" variante="secundario" icono="arrow-left-right">Ajustar existencia</x-boton>
            <x-boton :href="route('productos.edit', $producto)" icono="pencil">Editar precio</x-boton>
        </x-slot:acciones>
    </x-encabezado>

    <x-galeria :diseno="$producto->diseno" />

    <div class="grid gap-4 sm:grid-cols-3">
        <x-estadistica etiqueta="Disponibles" :valor="Formato::numero($producto->existencia)" icono="package" :detalle="$producto->estado->name" />
        <x-estadistica etiqueta="Precio de venta" :valor="Formato::dinero($producto->precio_venta)" icono="shopping-bag" />
        @can('ganancias')
            <x-estadistica etiqueta="Costo promedio" :valor="Formato::dinero($producto->costo_promedio)" icono="receipt" />
        @endcan
    </div>

    <section class="flex flex-col gap-4">
        <h2 class="font-titulo text-lg font-semibold text-tinta">Historial</h2>
        @if ($movimientos->isEmpty())
            <x-vacio titulo="Sin movimientos" icono="arrow-left-right">Las producciones, las ventas y los ajustes aparecerán aquí.</x-vacio>
        @else
            <x-tabla :columnas="['Fecha', 'Movimiento', 'Había', 'Cambio', 'Quedó', 'Responsable']" descripcion="Historial del producto">
                @foreach ($movimientos as $movimiento)
                    <tr>
                        <td class="whitespace-nowrap">{{ $movimiento->fecha->translatedFormat('j M Y, g:i a') }}</td>
                        <td>{{ $movimiento->tipo->etiqueta() }}<span class="block text-suave">{{ $movimiento->observaciones }}</span></td>
                        <td>{{ $movimiento->saldo_anterior }}</td>
                        <td @class(['font-medium', 'text-exito' => $movimiento->cantidad > 0, 'text-error' => $movimiento->cantidad < 0])>{{ sprintf('%+d', $movimiento->cantidad) }}</td>
                        <td>{{ $movimiento->saldo_nuevo }}</td>
                        <td>{{ $movimiento->usuario?->name ?? 'Sistema' }}</td>
                    </tr>
                @endforeach
            </x-tabla>
            {{ $movimientos->links() }}
        @endif
    </section>

    <x-modal id="ajuste" titulo="Ajustar existencia" :data-abierto="$errors->hasAny(['sentido', 'cantidad', 'motivo'])">
        <form id="form-ajuste" method="POST" action="{{ route('productos.ajustes.store', $producto) }}" class="flex flex-col gap-4">
            @csrf
            <p class="text-sm text-suave">Úsalo para las manillas que ya tenías hechas, para corregir un conteo o registrar un daño. No descuenta materiales.</p>
            <x-campo nombre="sentido" etiqueta="Qué ocurrió" :opciones="['entrada' => 'Entraron manillas', 'salida' => 'Salieron manillas']" required />
            <x-campo nombre="cantidad" tipo="number" step="1" min="1" etiqueta="Cantidad" required />
            <x-campo nombre="motivo" etiqueta="Motivo" placeholder="Manillas que ya tenía" maxlength="255" required />
        </form>
        <x-slot:acciones>
            <x-boton variante="secundario" data-cerrar-modal>Cancelar</x-boton>
            <x-boton type="submit" form="form-ajuste">Registrar ajuste</x-boton>
        </x-slot:acciones>
    </x-modal>
</x-layouts.app>
