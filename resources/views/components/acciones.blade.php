@props(['modelo', 'ruta', 'nombre' => null])

@php($nombre ??= $modelo->nombre)

<div class="flex gap-2">
    <a href="{{ route($ruta.'.edit', $modelo) }}" aria-label="Editar {{ $nombre }}" title="Editar" class="grid size-10 place-items-center rounded-lg text-enlace hover:bg-realce">
        <x-icono nombre="pencil" class="size-4" />
    </a>
    <form method="POST" action="{{ route($ruta.'.destroy', $modelo) }}" data-confirmar="Vas a eliminar {{ $nombre }}. Esta acción no se puede deshacer.">
        @csrf
        @method('DELETE')
        <button type="submit" aria-label="Eliminar {{ $nombre }}" title="Eliminar" class="grid size-10 place-items-center rounded-lg text-error hover:bg-error-fondo">
            <x-icono nombre="trash-2" class="size-4" />
        </button>
    </form>
</div>
