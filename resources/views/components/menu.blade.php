<nav aria-label="Menú principal" class="flex flex-col gap-6">
    @foreach (config('navegacion') as $grupo => $todos)
        @php($enlaces = array_filter($todos, fn ($enlace) => ! isset($enlace['permiso']) || auth()->user()?->can($enlace['permiso'])))
        @continue($enlaces === [])
        <div class="flex flex-col gap-1">
            <p class="px-3 text-xs font-medium text-enlace">{{ $grupo }}</p>

            @foreach ($enlaces as $enlace)
                @if (Route::has($enlace['ruta']))
                    @php($activo = request()->routeIs(Str::before($enlace['ruta'], '.index'), Str::before($enlace['ruta'], '.index').'.*'))
                    <a href="{{ route($enlace['ruta']) }}" @if ($activo) aria-current="page" @endif
                        @class([
                            'flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium',
                            'bg-menu-activo text-menu-activo-texto' => $activo,
                            'text-texto hover:bg-realce' => ! $activo,
                        ])>
                        <x-icono :nombre="$enlace['icono']" />
                        {{ $enlace['texto'] }}
                    </a>
                @else
                    <span class="flex items-center gap-3 px-3 py-2 text-sm text-suave">
                        <x-icono :nombre="$enlace['icono']" />
                        {{ $enlace['texto'] }}
                        <span class="ml-auto text-xs">Pronto</span>
                    </span>
                @endif
            @endforeach
        </div>
    @endforeach
</nav>
