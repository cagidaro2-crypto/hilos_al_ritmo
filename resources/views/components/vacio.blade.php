@props(['titulo', 'icono' => 'clipboard-list'])

<div {{ $attributes->merge(['class' => 'flex flex-col items-center gap-3 rounded-xl border border-dashed border-borde-fuerte px-6 py-10 text-center']) }}>
    <x-icono :nombre="$icono" class="size-8 text-icono" />
    <p class="font-medium text-tinta">{{ $titulo }}</p>
    <div class="max-w-md text-sm text-suave">{{ $slot }}</div>
</div>
