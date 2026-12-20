@props(['variante' => 'primario', 'icono' => null, 'href' => null, 'type' => 'button'])

@php
    $clases = 'inline-flex min-h-11 items-center justify-center gap-2 rounded-lg px-4 text-sm font-medium whitespace-nowrap disabled:cursor-not-allowed disabled:opacity-50 '.match ($variante) {
        'secundario' => 'border border-borde-fuerte bg-panel text-enlace hover:bg-realce',
        'peligro' => 'bg-red-700 text-white hover:bg-red-800',
        default => 'bg-boton text-white hover:bg-boton-fuerte',
    };
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $clases]) }}>
        @if ($icono)<x-icono :nombre="$icono" class="size-4" />@endif
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $clases]) }}>
        @if ($icono)<x-icono :nombre="$icono" class="size-4" />@endif
        {{ $slot }}
    </button>
@endif
