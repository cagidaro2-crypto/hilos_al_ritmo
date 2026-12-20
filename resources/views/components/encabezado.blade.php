@props(['titulo', 'descripcion' => null])

<div data-encabezado {{ $attributes->merge(['class' => 'flex flex-wrap items-end justify-between gap-4']) }}>
    <div class="flex max-w-2xl flex-col gap-1">
        <h1 class="font-titulo text-2xl font-bold text-balance text-tinta sm:text-3xl">{{ $titulo }}</h1>
        @if ($descripcion)
            <p class="text-suave">{{ $descripcion }}</p>
        @endif
    </div>
    @isset($acciones)
        <div class="flex flex-wrap gap-2">{{ $acciones }}</div>
    @endisset
</div>
