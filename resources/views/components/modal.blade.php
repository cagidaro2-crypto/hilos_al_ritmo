@props(['id', 'titulo', 'ancho' => 'max-w-lg'])

<dialog id="{{ $id }}" aria-labelledby="{{ $id }}-titulo" {{ $attributes->merge(['class' => 'm-auto w-[calc(100%-2rem)] '.$ancho.' rounded-xl border border-borde bg-ventana p-0 text-texto backdrop:bg-lila-950/60']) }}>
    <div class="flex flex-col gap-5 p-6">
        <div class="flex items-start justify-between gap-4">
            <h2 id="{{ $id }}-titulo" class="font-titulo text-xl font-semibold text-tinta">{{ $titulo }}</h2>
            <button type="button" data-cerrar-modal aria-label="Cerrar" class="-m-2 grid size-11 shrink-0 place-items-center rounded-lg text-suave hover:bg-realce">
                <x-icono nombre="x" />
            </button>
        </div>
        {{ $slot }}
        @isset($acciones)
            <div class="flex flex-wrap justify-end gap-2">{{ $acciones }}</div>
        @endisset
    </div>
</dialog>
