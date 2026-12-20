@props(['enlaces'])

<nav aria-label="Secciones" class="flex gap-6 border-b border-borde">
    @foreach ($enlaces as $texto => $ruta)
        <a href="{{ route($ruta) }}" @if (request()->routeIs($ruta)) aria-current="page" @endif
            @class(['-mb-px border-b-2 py-3 text-sm font-medium', 'border-acento text-tinta' => request()->routeIs($ruta), 'border-transparent text-suave hover:text-enlace' => ! request()->routeIs($ruta)])>{{ $texto }}</a>
    @endforeach
</nav>
