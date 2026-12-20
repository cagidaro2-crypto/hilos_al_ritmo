@use('App\Support\Formato')
@can('ganancias')
    <p class="rounded-lg bg-realce px-4 py-3 text-sm text-tinta">Materiales de una manilla: <strong class="tabular-nums">{{ Formato::dinero($costo) }}</strong></p>
@endcan
