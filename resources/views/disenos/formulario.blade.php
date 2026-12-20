@use('Illuminate\Support\Facades\Storage')

@php
    $titulo = $diseno->exists ? 'Editar diseño' : 'Nuevo diseño';
    $filas = old('materiales', $diseno->materiales->isNotEmpty() ? $diseno->materiales->map(fn ($linea) => $linea->only(['material_id', 'cantidad', 'medida']))->all() : [[]]);
    $fotos = $diseno->exists ? $diseno->fotos->keyBy('orden') : collect();
@endphp

<x-layouts.app :titulo="$titulo">
    <x-encabezado :titulo="$titulo" />

    <form method="POST" enctype="multipart/form-data" data-calculo="{{ route('disenos.costo') }}" action="{{ $diseno->exists ? route('disenos.update', $diseno) : route('disenos.store') }}" class="flex max-w-4xl flex-col gap-6">
        @csrf
        @if ($diseno->exists)
            @method('PUT')
        @endif

        <x-tarjeta titulo="Datos de la manilla">
            <div class="grid gap-4 sm:grid-cols-2">
                <x-campo nombre="nombre" etiqueta="Nombre" :valor="$diseno->nombre" placeholder="Trenza lila" maxlength="120" required />
                <x-campo nombre="categoria_diseno_id" etiqueta="Categoría" :valor="$diseno->categoria_diseno_id" :opciones="$categorias" :ayuda="$categorias->isEmpty() ? 'Primero crea una en la pestaña Categorías de diseño.' : null" required />
                <x-campo nombre="tecnica" etiqueta="Técnica" :valor="$diseno->tecnica" placeholder="Trenzado, macramé" maxlength="100" />
                <x-campo nombre="estado" etiqueta="Estado" :valor="$diseno->estado?->value ?? 'activo'" :opciones="['activo' => 'Activo', 'inactivo' => 'Inactivo']" required />
                <div class="sm:col-span-2"><x-campo nombre="descripcion" tipo="textarea" etiqueta="Descripción" :valor="$diseno->descripcion" /></div>
            </div>
        </x-tarjeta>

        <x-filas titulo="Materiales de una manilla" agregar="Agregar material" vista="disenos.fila" :filas="$filas" :datos="['materiales' => $materiales]" :valores="$valores" ordenable
            ayuda="Ponlos en el orden de los colores. Para 3 hebras de 90 cm escribe 3 y 90. En broches y dijes basta con la cantidad de piezas." />

        <div data-resultado aria-live="polite"></div>

        <x-tarjeta titulo="Precio y fotos">
            <div class="grid gap-4 sm:grid-cols-2">
                <x-campo nombre="precio_sugerido" tipo="number" step="0.01" min="0" etiqueta="Precio sugerido de venta" :valor="$diseno->precio_sugerido" required />
                @foreach ([1, 2, 3] as $orden)
                    <div class="flex flex-col gap-2">
                        <x-campo nombre="fotos[{{ $orden }}]" tipo="file" :etiqueta="$orden === 1 ? 'Foto principal' : 'Foto '.$orden" accept="image/jpeg,image/png,image/webp" :ayuda="$fotos->has($orden) ? 'Elige otra solo si quieres reemplazarla.' : 'Opcional. Máximo 4 MB.'" />
                        @if ($fotos->has($orden))
                            <label class="flex min-h-11 items-center gap-3 text-sm">
                                <img src="{{ Storage::disk('public')->url($fotos[$orden]->ruta) }}" alt="Foto {{ $orden }} actual" class="size-14 rounded-lg object-cover">
                                <input type="checkbox" name="quitar_fotos[]" value="{{ $orden }}" class="size-5 accent-boton"> Quitar esta foto
                            </label>
                        @endif
                    </div>
                @endforeach
            </div>
        </x-tarjeta>

        <div class="flex flex-wrap gap-2">
            <x-boton type="submit">Guardar</x-boton>
            <x-boton :href="route('disenos.index')" variante="secundario" data-cancelar>Cancelar</x-boton>
        </div>
    </form>
</x-layouts.app>
