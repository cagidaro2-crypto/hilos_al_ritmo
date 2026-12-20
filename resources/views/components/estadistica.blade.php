@props(['etiqueta', 'valor', 'icono', 'detalle' => null])

<div {{ $attributes->merge(['class' => 'flex items-start justify-between gap-3 rounded-xl border border-borde bg-panel p-5']) }}>
    <div class="flex min-w-0 flex-col gap-1">
        <p class="text-sm text-suave">{{ $etiqueta }}</p>
        <p class="font-titulo text-2xl font-bold text-tinta tabular-nums">{{ $valor }}</p>
        @if ($detalle)
            <p class="text-sm text-suave">{{ $detalle }}</p>
        @endif
    </div>
    <x-icono :nombre="$icono" class="text-icono" />
</div>
