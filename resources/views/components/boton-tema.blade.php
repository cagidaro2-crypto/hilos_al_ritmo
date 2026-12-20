{{-- Cambia entre Amanecer y Noche estrellada. Cada icono muestra el tema al que se pasa. --}}
<button type="button" data-cambiar-tema {{ $attributes->merge(['class' => 'grid size-11 shrink-0 place-items-center rounded-lg text-enlace hover:bg-realce']) }}>
    <span class="noche:hidden"><x-icono nombre="moon-star" /><span class="sr-only">Cambiar al tema Noche estrellada</span></span>
    <span class="hidden noche:block"><x-icono nombre="sunrise" /><span class="sr-only">Cambiar al tema Amanecer</span></span>
</button>
