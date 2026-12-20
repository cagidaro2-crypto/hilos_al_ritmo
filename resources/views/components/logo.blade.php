{{-- Cada tema muestra su propio logo. El oculto no se descarga hasta que se cambia de tema. --}}
<span {{ $attributes->merge(['class' => 'block shrink-0 rounded-full border border-borde']) }}>
    <img src="{{ Vite::asset('resources/images/logo-amanecer.webp') }}" alt="Hilo al Ritmo. Crea, teje, decora" width="708" height="708" loading="lazy" class="h-auto w-full noche:hidden">
    <img src="{{ Vite::asset('resources/images/logo-noche.webp') }}" alt="Hilo al Ritmo. Crea, teje, decora" width="728" height="728" loading="lazy" class="hidden h-auto w-full noche:block">
</span>
