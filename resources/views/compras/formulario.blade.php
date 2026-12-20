@php
    $titulo = $compra->exists ? "Editar compra {$compra->numero}" : 'Nueva compra';
    $filas = old('detalles', $compra->exists ? $compra->detalles->map(fn ($detalle) => [...$detalle->only(['material_id', 'cantidad', 'precio_unitario']), 'unidad' => $detalle->unidad->value])->all() : [[]]);
@endphp

<x-layouts.app :titulo="$titulo">
    <x-encabezado :titulo="$titulo" />

    <form method="POST" action="{{ $compra->exists ? route('compras.update', $compra) : route('compras.store') }}" class="flex max-w-4xl flex-col gap-6">
        @csrf
        @if ($compra->exists)
            @method('PUT')
        @endif

        <x-tarjeta>
            <div class="grid gap-4 sm:grid-cols-2">
                <x-campo nombre="proveedor_id" etiqueta="Proveedor" :valor="$compra->proveedor_id" :opciones="$proveedores" :ayuda="$proveedores->isEmpty() ? 'Primero registra un proveedor en el menú Proveedores.' : null" required />
                <x-campo nombre="fecha" tipo="date" etiqueta="Fecha" :valor="$compra->fecha->toDateString()" max="{{ now()->toDateString() }}" required />
            </div>
        </x-tarjeta>

        <x-filas titulo="Materiales comprados" agregar="Agregar material" vista="compras.fila" :filas="$filas" :datos="['materiales' => $materiales, 'unidades' => $unidades]" :valores="$valores" />

        <p class="flex items-baseline justify-between border-t border-borde pt-4 font-medium">Total <span data-total class="font-titulo text-2xl font-bold text-tinta tabular-nums">$ 0</span></p>

        <x-campo nombre="observaciones" tipo="textarea" etiqueta="Observaciones" :valor="$compra->observaciones" />

        <div class="flex flex-wrap gap-2">
            <x-boton type="submit" name="accion" value="confirmar">Confirmar compra</x-boton>
            <x-boton type="submit" name="accion" value="borrador" variante="secundario">Guardar borrador</x-boton>
            <x-boton :href="route('compras.index')" variante="secundario" data-cancelar>Cancelar</x-boton>
        </div>
    </form>
</x-layouts.app>
