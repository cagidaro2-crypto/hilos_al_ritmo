<x-layouts.app titulo="Nueva venta">
    <x-encabezado titulo="Nueva venta" />

    <form method="POST" action="{{ route('ventas.store') }}" class="flex max-w-4xl flex-col gap-6">
        @csrf
        <x-tarjeta>
            <div class="grid gap-4 sm:grid-cols-2">
                <x-campo nombre="cliente_id" etiqueta="Cliente" :opciones="$clientes" :ayuda="$clientes->isEmpty() ? 'Primero registra un cliente en el menú Clientes.' : null" required />
                <x-campo nombre="metodo_pago_id" etiqueta="Método de pago" :opciones="$metodos" required />
            </div>
        </x-tarjeta>

        <x-filas titulo="Manillas" agregar="Agregar manilla" vista="ventas.fila" :filas="old('detalles', [[]])" :datos="['productos' => $productos]" :valores="$valores"
            :ayuda="$productos->isEmpty() ? 'No hay manillas disponibles. Registra una producción o ajusta la existencia en Productos terminados.' : null" />

        <p class="flex items-baseline justify-between border-t border-borde pt-4 font-medium">Total <span data-total class="font-titulo text-2xl font-bold text-tinta tabular-nums">$ 0</span></p>

        <x-campo nombre="observaciones" tipo="textarea" etiqueta="Observaciones" />

        <div class="flex flex-wrap gap-2">
            <x-boton type="submit">Registrar venta</x-boton>
            <x-boton :href="route('ventas.index')" variante="secundario" data-cancelar>Cancelar</x-boton>
        </div>
    </form>
</x-layouts.app>
