<x-layouts.app titulo="Reportes">
    <x-encabezado titulo="Reportes" descripcion="Elige uno para filtrarlo, imprimirlo o llevarlo a Excel." />

    <ul class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        @foreach ($reportes as $reporte)
            <li class="relative rounded-xl border border-borde bg-panel p-5 hover:border-acento">
                <h2 class="font-titulo text-lg font-semibold text-tinta">
                    <a href="{{ route('reportes.show', $reporte) }}" class="after:absolute after:inset-0">{{ $reporte->titulo() }}</a>
                </h2>
                <p class="text-sm text-suave">{{ $reporte->descripcion() }}</p>
            </li>
        @endforeach
    </ul>
</x-layouts.app>
