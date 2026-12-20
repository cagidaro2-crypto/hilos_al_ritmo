<x-layouts.app titulo="Nueva producción">
    <x-encabezado titulo="Nueva producción" />

    <form method="POST" action="{{ route('producciones.store') }}" data-calculo="{{ route('producciones.calculo') }}" class="flex max-w-4xl flex-col gap-6">
        @csrf
        <x-tarjeta>
            <div class="grid gap-4 sm:grid-cols-2">
                <x-campo nombre="diseno_id" etiqueta="Diseño" :valor="$elegido" :opciones="$disenos" :ayuda="$disenos->isEmpty() ? 'Primero crea un diseño con sus materiales.' : null" required />
                <x-campo nombre="cantidad" tipo="number" step="1" min="1" etiqueta="Cantidad de manillas" valor="1" required />
            </div>
        </x-tarjeta>

        <div data-resultado aria-live="polite"></div>

        <x-tarjeta>
            <div class="grid gap-4 sm:grid-cols-2">
                <x-campo nombre="costo_adicional" tipo="number" step="0.01" min="0" etiqueta="Costo adicional" ayuda="Opcional, por toda la producción. Por ejemplo, mano de obra. No lo registres también en Gastos." />
                <x-campo nombre="observaciones" tipo="textarea" etiqueta="Observaciones" />
            </div>
        </x-tarjeta>

        <div class="flex flex-wrap gap-2">
            <x-boton type="submit">Confirmar producción</x-boton>
            <x-boton :href="route('producciones.index')" variante="secundario" data-cancelar>Cancelar</x-boton>
        </div>
    </form>
</x-layouts.app>
