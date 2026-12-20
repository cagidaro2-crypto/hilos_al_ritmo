@if ($paginator->hasPages())
    @php($boton = 'inline-flex size-11 items-center justify-center rounded-lg border border-borde bg-panel text-sm font-medium')
    <nav aria-label="Páginas" class="flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-suave">{{ $paginator->firstItem() }} a {{ $paginator->lastItem() }} de {{ $paginator->total() }}</p>
        <div class="flex flex-wrap gap-1">
            @if (! $paginator->onFirstPage())
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Página anterior" class="{{ $boton }} text-enlace hover:bg-realce">&lsaquo;</a>
            @endif
            @foreach ($elements as $elemento)
                @if (is_string($elemento))
                    <span class="inline-flex size-11 items-center justify-center text-suave">{{ $elemento }}</span>
                @else
                    @foreach ($elemento as $pagina => $url)
                        @if ($pagina === $paginator->currentPage())
                            <span aria-current="page" class="inline-flex size-11 items-center justify-center rounded-lg bg-menu-activo text-sm font-medium text-menu-activo-texto">{{ $pagina }}</span>
                        @else
                            <a href="{{ $url }}" aria-label="Página {{ $pagina }}" class="{{ $boton }} text-enlace hover:bg-realce">{{ $pagina }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Página siguiente" class="{{ $boton }} text-enlace hover:bg-realce">&rsaquo;</a>
            @endif
        </div>
    </nav>
@endif
