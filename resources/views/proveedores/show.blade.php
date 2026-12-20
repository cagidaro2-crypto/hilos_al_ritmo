@use('App\Support\Formato')

<x-layouts.app :titulo="$proveedor->nombre">
    <x-encabezado :titulo="$proveedor->nombre" :descripcion="$proveedor->empresa">
        <x-slot:acciones><x-boton :href="route('proveedores.edit', $proveedor)" icono="pencil">Editar</x-boton></x-slot:acciones>
    </x-encabezado>

    <x-contacto :persona="$proveedor" />

    <x-tarjeta titulo="Materiales que suministra">
        @forelse ($materiales as $material)
            <p class="flex justify-between gap-3 text-sm"><span>{{ $material->nombre }}</span><span class="tabular-nums">{{ $material->conUnidad($material->existencia) }}</span></p>
        @empty
            <p class="text-sm text-suave">Elige este proveedor al registrar un material y aparecerá aquí.</p>
        @endforelse
    </x-tarjeta>

    <x-tarjeta titulo="Últimas compras">
        @forelse ($compras as $compra)
            <p class="flex justify-between gap-3 text-sm"><span>{{ $compra->numero }}, {{ $compra->fecha->translatedFormat('j M Y') }}</span><span class="tabular-nums">{{ Formato::dinero($compra->total) }}</span></p>
        @empty
            <p class="text-sm text-suave">Todavía no hay compras a este proveedor.</p>
        @endforelse
    </x-tarjeta>
</x-layouts.app>
