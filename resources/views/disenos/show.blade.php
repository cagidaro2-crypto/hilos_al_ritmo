@use('App\Enums\EstadoRegistro')
@use('App\Support\Formato')

<x-layouts.app :titulo="$diseno->nombre">
    <x-encabezado :titulo="$diseno->nombre" :descripcion="$diseno->codigo.', '.$diseno->categoria->nombre">
        <x-slot:acciones>
            <x-boton :href="route('disenos.create', ['plantilla' => $diseno->id])" variante="secundario" icono="copy">Usar como plantilla</x-boton>
            <x-boton :href="route('disenos.edit', $diseno)" variante="secundario" icono="pencil">Editar</x-boton>
            @if ($diseno->estado === EstadoRegistro::Activo && auth()->user()->can('produccion'))
                <x-boton :href="route('producciones.create', ['diseno' => $diseno->id])" icono="hammer">Producir</x-boton>
            @endif
        </x-slot:acciones>
    </x-encabezado>

    <x-galeria :diseno="$diseno" />

    <div class="grid gap-4 sm:grid-cols-3">
        <x-estadistica etiqueta="Precio sugerido" :valor="Formato::dinero($diseno->precio_sugerido)" icono="shopping-bag" />
        @can('ganancias')
            <x-estadistica etiqueta="Costo estimado de materiales" :valor="Formato::dinero($costo)" icono="receipt" />
        @endcan
        <x-estadistica etiqueta="Manillas disponibles" :valor="Formato::numero($diseno->productoTerminado?->existencia)" icono="package" />
    </div>

    <x-tarjeta titulo="Datos del diseño">
        <x-ficha :datos="['Técnica' => $diseno->tecnica, 'Estado' => $diseno->estado->name, 'Descripción' => $diseno->descripcion]" />
    </x-tarjeta>

    <section class="flex flex-col gap-4">
        <h2 class="font-titulo text-lg font-semibold text-tinta">Materiales de una manilla</h2>
        <x-tabla :columnas="['Orden', 'Material', 'Color', 'Hebras o piezas', 'Medida', 'Consumo']" descripcion="Materiales de una manilla">
            @foreach ($diseno->materiales as $linea)
                <tr>
                    <td>{{ $linea->orden }}</td>
                    <td class="font-medium text-tinta">{{ $linea->material->nombre }}</td>
                    <td><x-muestra-color :color="$linea->material->color" /></td>
                    <td>{{ $linea->cantidad }}</td>
                    <td class="whitespace-nowrap">{{ $linea->material->unidad_base->value === 'cm' ? Formato::numero($linea->medida).' cm' : 'Pieza' }}</td>
                    <td class="whitespace-nowrap">{{ $linea->material->conUnidad($linea->consumoPorManilla()) }}</td>
                </tr>
            @endforeach
        </x-tabla>
    </section>

    <x-tarjeta titulo="Últimas producciones">
        @forelse ($producciones as $produccion)
            <p class="flex justify-between gap-3 text-sm">
                <span>{{ $produccion->numero }}, {{ $produccion->fecha->translatedFormat('j M Y') }}</span>
                <span>{{ $produccion->cantidad }} {{ $produccion->cantidad === 1 ? 'manilla' : 'manillas' }}, {{ mb_strtolower($produccion->estado->name) }}</span>
            </p>
        @empty
            <p class="text-sm text-suave">Todavía no se ha producido.</p>
        @endforelse
    </x-tarjeta>
</x-layouts.app>
