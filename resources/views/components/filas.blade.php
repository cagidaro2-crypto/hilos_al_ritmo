@props(['titulo', 'agregar', 'vista', 'filas', 'datos' => [], 'valores' => [], 'ordenable' => false, 'ayuda' => null])

{{-- Lista de renglones que se agregan y se quitan. La plantilla usa __i__ donde va el número de renglón. --}}
<x-tarjeta :titulo="$titulo" data-filas data-valores="{{ json_encode($valores, JSON_FORCE_OBJECT) }}" data-siguiente="{{ count($filas) ? max(array_keys($filas)) + 1 : 0 }}">
    @if ($ayuda)
        <p class="text-sm text-suave">{{ $ayuda }}</p>
    @endif
    <div data-lista class="flex flex-col gap-4">
        @foreach ($filas as $indice => $fila)
            <x-fila :ordenable="$ordenable">@include($vista, ['indice' => $indice, 'fila' => $fila, ...$datos])</x-fila>
        @endforeach
    </div>
    <template>
        <x-fila :ordenable="$ordenable">@include($vista, ['indice' => '__i__', 'fila' => [], ...$datos])</x-fila>
    </template>
    <div><x-boton variante="secundario" icono="plus" data-agregar-fila>{{ $agregar }}</x-boton></div>
</x-tarjeta>
