@use('Illuminate\Support\Facades\Storage')
@props(['material'])

<article {{ $attributes->merge(['class' => 'relative flex flex-col overflow-hidden rounded-xl border border-borde bg-panel hover:border-acento']) }}>
    @if ($material->foto)
        <img src="{{ Storage::disk('public')->url($material->foto) }}" alt="" loading="lazy" class="aspect-[4/3] w-full object-cover">
    @elseif ($material->color)
        {{-- Sin foto, la tarjeta muestra el color del material. --}}
        <div class="aspect-[4/3] w-full border-b border-borde" style="background-color: {{ $material->color->codigo_hex }}"></div>
    @else
        <div class="grid aspect-[4/3] w-full place-items-center bg-realce"><x-icono nombre="boxes" class="size-10 text-icono" /></div>
    @endif

    <div class="flex flex-1 flex-col gap-3 p-4">
        <div>
            <h2 class="font-titulo text-lg leading-snug font-semibold text-tinta">
                {{-- El enlace cubre toda la tarjeta; los botones quedan por encima. --}}
                <a href="{{ route('materiales.show', $material) }}" class="break-words after:absolute after:inset-0">{{ $material->nombre }}</a>
            </h2>
            <p class="text-sm text-suave">{{ $material->codigo }}, {{ $material->categoria->nombre }}</p>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-2">
            <p class="font-medium text-tinta tabular-nums">{{ $material->conUnidad($material->existencia) }}</p>
            <x-insignia :tipo="$material->estadoInventario()->insignia()">{{ $material->estadoInventario()->etiqueta() }}</x-insignia>
        </div>

        <div class="mt-auto flex items-center justify-between gap-2 border-t border-linea pt-2 text-sm">
            <x-muestra-color :color="$material->color" />
            <div class="relative z-[1]"><x-acciones :modelo="$material" ruta="materiales" /></div>
        </div>
    </div>
</article>
