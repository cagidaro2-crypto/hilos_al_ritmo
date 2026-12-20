@use('App\Enums\UnidadBase')
@use('App\Support\Formato')
@use('Illuminate\Support\Facades\Storage')

@php
    $esHilo = $material->unidad_base === UnidadBase::Centimetro;
    $estado = $material->estadoInventario();
    $datos = [
        'Código' => $material->codigo,
        'Categoría' => $material->categoria->nombre,
        'Tipo de accesorio' => $material->tipoAccesorio?->nombre,
        'Proveedor' => $material->proveedor?->nombre,
        'Precio de compra' => Formato::dinero($material->precio_compra).' por '.$material->unidad_compra->singular(),
        'Centímetros por rollo' => $material->cm_por_rollo ? Formato::numero($material->cm_por_rollo) : null,
        'Registrado' => $material->created_at->translatedFormat('j \d\e F \d\e Y'),
        'Descripción' => $material->descripcion,
    ];
@endphp

<x-layouts.app :titulo="$material->nombre">
    <x-encabezado :titulo="$material->nombre">
        <x-slot:acciones>
            <x-boton data-abrir-modal="ajuste" variante="secundario" icono="arrow-left-right">Ajustar existencia</x-boton>
            <x-boton :href="route('materiales.edit', $material)" icono="pencil">Editar</x-boton>
        </x-slot:acciones>
    </x-encabezado>

    <div class="grid gap-4 sm:grid-cols-3">
        <x-estadistica etiqueta="Existencia" :valor="$material->conUnidad($material->existencia)" icono="boxes" :detalle="$estado->etiqueta()" />
        <x-estadistica etiqueta="Stock mínimo" :valor="$material->conUnidad($material->stock_minimo)" icono="triangle-alert" />
        <x-estadistica :etiqueta="$esHilo ? 'Costo promedio por metro' : 'Costo promedio por unidad'" :valor="Formato::dinero($esHilo ? bcmul($material->costo_promedio, '100', 6) : $material->costo_promedio)" icono="receipt" />
    </div>

    <x-tarjeta titulo="Datos del material">
        <div class="flex flex-col gap-6 sm:flex-row">
            @if ($material->foto)
                <img src="{{ Storage::disk('public')->url($material->foto) }}" alt="Fotografía de {{ $material->nombre }}" class="size-40 shrink-0 rounded-lg object-cover">
            @endif
            <dl class="grid flex-1 gap-4 text-sm sm:grid-cols-2">
                <div><dt class="text-suave">Color</dt><dd><x-muestra-color :color="$material->color" /></dd></div>
                @foreach (array_filter($datos) as $etiqueta => $valor)
                    <div><dt class="text-suave">{{ $etiqueta }}</dt><dd class="font-medium text-tinta">{{ $valor }}</dd></div>
                @endforeach
            </dl>
        </div>
    </x-tarjeta>

    <section class="flex flex-col gap-4">
        <h2 class="font-titulo text-lg font-semibold text-tinta">Historial de movimientos</h2>
        @if ($movimientos->isEmpty())
            <x-vacio titulo="Sin movimientos" icono="arrow-left-right">Las compras, los consumos y los ajustes aparecerán aquí.</x-vacio>
        @else
            <x-tabla :columnas="['Fecha', 'Movimiento', 'Había', 'Cambio', 'Quedó', 'Responsable']" descripcion="Historial de movimientos">
                @foreach ($movimientos as $movimiento)
                    <tr>
                        <td class="whitespace-nowrap">{{ $movimiento->fecha->translatedFormat('j M Y, g:i a') }}</td>
                        <td>
                            {{ $movimiento->tipo->etiqueta() }}
                            @if ($movimiento->observaciones)
                                <span class="block text-suave">{{ $movimiento->observaciones }}</span>
                            @endif
                        </td>
                        <td class="whitespace-nowrap tabular-nums">{{ $material->conUnidad($movimiento->saldo_anterior) }}</td>
                        <td><x-cantidad :movimiento="$movimiento" :material="$material" /></td>
                        <td class="whitespace-nowrap tabular-nums">{{ $material->conUnidad($movimiento->saldo_nuevo) }}</td>
                        <td>{{ $movimiento->usuario?->name ?? 'Sistema' }}</td>
                    </tr>
                @endforeach
            </x-tabla>
            {{ $movimientos->links() }}
        @endif
    </section>

    <x-modal id="ajuste" titulo="Ajustar existencia" :data-abierto="$errors->hasAny(['sentido', 'cantidad', 'unidad', 'motivo'])">
        <form id="form-ajuste" method="POST" action="{{ route('materiales.ajustes.store', $material) }}" class="flex flex-col gap-4">
            @csrf
            <p class="text-sm text-suave">Úsalo para corregir un conteo o registrar un daño. Las compras y la producción se descuentan en sus propios módulos.</p>
            <x-campo nombre="sentido" etiqueta="Qué ocurrió" :opciones="['entrada' => 'Entró material', 'salida' => 'Salió material']" required />
            <div class="grid gap-4 sm:grid-cols-2">
                <x-campo nombre="cantidad" tipo="number" step="0.01" min="0.01" etiqueta="Cantidad" required />
                <x-campo nombre="unidad" etiqueta="Unidad" :valor="$material->unidad_base->value" :opciones="$unidades" required />
            </div>
            <x-campo nombre="motivo" etiqueta="Motivo" placeholder="Conteo físico" maxlength="255" required />
        </form>
        <x-slot:acciones>
            <x-boton variante="secundario" data-cerrar-modal>Cancelar</x-boton>
            <x-boton type="submit" form="form-ajuste">Registrar ajuste</x-boton>
        </x-slot:acciones>
    </x-modal>
</x-layouts.app>
