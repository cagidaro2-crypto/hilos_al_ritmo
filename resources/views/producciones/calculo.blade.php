@use('App\Support\Formato')

@if ($lineas === null)
    <p class="text-sm text-suave">Elige un diseño y una cantidad para ver los materiales necesarios.</p>
@else
    @php($faltan = $lineas->filter(fn ($linea) => bccomp($linea['faltante'], '0', 2) > 0))
    <div class="flex flex-col gap-3">
        <p @class(['rounded-lg border px-4 py-3 text-sm', 'border-error-borde bg-error-fondo text-error' => $faltan->isNotEmpty(), 'border-exito-borde bg-exito-fondo text-exito' => $faltan->isEmpty()])>
            {{ $faltan->isEmpty() ? 'Hay material suficiente.' : 'No alcanza el material. Revisa lo que falta.' }}
        </p>
        <x-tabla :columnas="['Material', 'Se usará', 'Tienes', 'Resultado']" descripcion="Materiales necesarios">
            @foreach ($lineas as $linea)
                <tr>
                    <td class="font-medium text-tinta">{{ $linea['material']->nombre }}</td>
                    <td class="whitespace-nowrap">{{ $linea['material']->conUnidad($linea['requerido']) }}</td>
                    <td class="whitespace-nowrap">{{ $linea['material']->conUnidad($linea['material']->existencia) }}</td>
                    <td class="whitespace-nowrap">
                        @if (bccomp($linea['faltante'], '0', 2) > 0)
                            <span class="font-medium text-error">Faltan {{ $linea['material']->conUnidad($linea['faltante']) }}</span>
                        @else
                            Quedan {{ $linea['material']->conUnidad($linea['queda']) }}
                        @endif
                    </td>
                </tr>
            @endforeach
        </x-tabla>
        @can('ganancias')
            <p class="text-sm">Costo de materiales: <strong>{{ Formato::dinero($lineas->reduce(fn ($total, $linea) => bcadd($total, $linea['costo'], 2), '0')) }}</strong></p>
        @endcan
    </div>
@endif
