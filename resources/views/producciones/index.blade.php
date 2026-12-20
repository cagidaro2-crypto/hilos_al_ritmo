<x-layouts.app titulo="Producción">
    <x-encabezado titulo="Producción" descripcion="Cada producción descuenta los materiales y suma manillas terminadas.">
        <x-slot:acciones><x-boton :href="route('producciones.create')" icono="plus">Nueva producción</x-boton></x-slot:acciones>
    </x-encabezado>

    <form method="GET" class="flex max-w-xl items-end gap-2">
        <div class="flex-1"><x-campo nombre="buscar" tipo="search" etiqueta="Buscar" :valor="request('buscar')" placeholder="Número o diseño" /></div>
        <x-boton type="submit" variante="secundario" icono="search">Buscar</x-boton>
    </form>

    @if ($producciones->isEmpty())
        <x-vacio titulo="No hay producciones para mostrar" icono="hammer">Necesitas un diseño con sus materiales y existencia suficiente.</x-vacio>
    @else
        <x-tabla :columnas="['Producción', 'Fecha', 'Diseño', 'Manillas', 'Responsable', 'Estado']" descripcion="Producciones">
            @foreach ($producciones as $produccion)
                <tr>
                    <td><a href="{{ route('producciones.show', $produccion) }}" class="font-medium text-enlace underline underline-offset-2">{{ $produccion->numero }}</a></td>
                    <td class="whitespace-nowrap">{{ $produccion->fecha->translatedFormat('j M Y, g:i a') }}</td>
                    <td>{{ $produccion->diseno->nombre }}</td>
                    <td>{{ $produccion->cantidad }}</td>
                    <td>{{ $produccion->usuario->name }}</td>
                    <td><x-insignia :tipo="$produccion->estado->insignia()">{{ $produccion->estado->name }}</x-insignia></td>
                </tr>
            @endforeach
        </x-tabla>
        {{ $producciones->links() }}
    @endif
</x-layouts.app>
