@props(['color'])

@if ($color)
    <span class="inline-flex items-center gap-2 font-medium text-tinta">
        <span class="size-5 shrink-0 rounded-full border border-borde-campo" style="background-color: {{ $color->codigo_hex }}"></span>
        {{ $color->nombre }}
    </span>
@else
    <span class="text-suave">Sin color</span>
@endif
