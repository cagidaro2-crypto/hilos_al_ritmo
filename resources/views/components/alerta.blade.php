@props(['tipo' => 'info'])

@php
    [$clases, $icono] = match ($tipo) {
        'exito' => ['border-exito-borde bg-exito-fondo text-exito', 'circle-check'],
        'aviso' => ['border-aviso-borde bg-aviso-fondo text-aviso', 'triangle-alert'],
        'error' => ['border-error-borde bg-error-fondo text-error', 'circle-alert'],
        default => ['border-borde-fuerte bg-realce text-tinta', 'info'],
    };
@endphp

<div data-alerta role="{{ $tipo === 'error' ? 'alert' : 'status' }}" {{ $attributes->merge(['class' => 'flex items-start gap-3 rounded-lg border px-4 py-3 text-sm '.$clases]) }}>
    <x-icono :nombre="$icono" />
    <div class="min-w-0 flex-1">{{ $slot }}</div>
    <button type="button" data-cerrar-alerta aria-label="Cerrar aviso" class="-m-2 grid size-9 shrink-0 place-items-center rounded-lg">
        <x-icono nombre="x" class="size-4" />
    </button>
</div>
