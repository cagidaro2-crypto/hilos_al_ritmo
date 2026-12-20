@props(['modelo', 'ruta'])

<form method="POST" action="{{ $modelo->exists ? route($ruta.'.update', $modelo) : route($ruta.'.store') }}" {{ $attributes->merge(['class' => 'flex max-w-3xl flex-col gap-6']) }}>
    @csrf
    @if ($modelo->exists)
        @method('PUT')
    @endif
    <x-tarjeta>
        <div class="grid gap-4 sm:grid-cols-2">{{ $slot }}</div>
    </x-tarjeta>
    <div class="flex flex-wrap gap-2">
        <x-boton type="submit">Guardar</x-boton>
        <x-boton :href="route($ruta.'.index')" variante="secundario" data-cancelar>Cancelar</x-boton>
    </div>
</form>
