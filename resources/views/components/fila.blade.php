@props(['ordenable' => false])

<div data-fila class="flex items-start gap-2 border-t border-borde pt-4 first:border-0 first:pt-0">
    <div class="grid min-w-0 flex-1 grid-cols-2 gap-3 sm:grid-cols-12">{{ $slot }}</div>
    <div class="flex flex-col pt-6 sm:flex-row">
        @if ($ordenable)
            <button type="button" data-subir-fila aria-label="Subir este renglón" title="Subir" class="grid size-10 place-items-center rounded-lg text-enlace hover:bg-realce">
                <x-icono nombre="arrow-up" class="size-4" />
            </button>
        @endif
        <button type="button" data-quitar-fila aria-label="Quitar este renglón" title="Quitar" class="grid size-10 place-items-center rounded-lg text-error hover:bg-error-fondo">
            <x-icono nombre="trash-2" class="size-4" />
        </button>
    </div>
</div>
