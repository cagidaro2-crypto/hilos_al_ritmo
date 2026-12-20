@props(['titulo' => null])

<section {{ $attributes->merge(['class' => 'flex flex-col gap-4 rounded-xl border border-borde bg-panel p-5']) }}>
    @if ($titulo)
        <h2 class="font-titulo text-lg font-semibold text-tinta">{{ $titulo }}</h2>
    @endif
    {{ $slot }}
</section>
