@php($titulo = $material->exists ? 'Editar material' : 'Nuevo material')

<x-layouts.app :titulo="$titulo">
    <x-encabezado :titulo="$titulo" />

    <form method="POST" enctype="multipart/form-data" action="{{ $material->exists ? route('materiales.update', $material) : route('materiales.store') }}" class="flex max-w-4xl flex-col gap-6">
        @csrf
        @if ($material->exists)
            @method('PUT')
        @endif

        <x-tarjeta titulo="Identificación">
            <div class="grid gap-4 sm:grid-cols-2">
                <x-campo nombre="nombre" etiqueta="Nombre" :valor="$material->nombre" placeholder="Hilo chino lila" maxlength="120" required />
                <x-campo nombre="categoria_id" etiqueta="Categoría" :valor="$material->categoria_id" :opciones="$categorias" required />
                <x-campo nombre="color_id" etiqueta="Color" :valor="$material->color_id" :opciones="$colores" vacia="Sin color" />
                <x-campo nombre="tipo_accesorio_id" etiqueta="Tipo de accesorio" :valor="$material->tipo_accesorio_id" :opciones="$tipos" vacia="No es un accesorio" />
                <x-campo nombre="proveedor_id" etiqueta="Proveedor" :valor="$material->proveedor_id" :opciones="$proveedores" vacia="Sin proveedor" />
                <x-campo nombre="descripcion" tipo="textarea" etiqueta="Descripción" :valor="$material->descripcion" />
                <x-campo nombre="foto" tipo="file" etiqueta="Fotografía" accept="image/jpeg,image/png,image/webp" :ayuda="$material->foto ? 'Elige otra solo si quieres reemplazar la actual. Máximo 4 MB.' : 'Opcional. JPG, PNG o WebP, máximo 4 MB.'" />
            </div>
        </x-tarjeta>

        <x-tarjeta titulo="Medidas y precio">
            <div class="grid gap-4 sm:grid-cols-2">
                <x-campo nombre="unidad_base" etiqueta="Se controla en" :valor="$material->unidad_base?->value" :opciones="$bases" ayuda="El hilo se guarda en centímetros aunque lo compres en metros o rollos." required />
                <x-campo nombre="stock_minimo" tipo="number" step="0.01" min="0" etiqueta="Stock mínimo" :valor="$material->stock_minimo ?? 0" ayuda="En centímetros o unidades. Debajo de esta cantidad verás una alerta." required />
                <x-campo nombre="precio_compra" tipo="number" step="0.01" min="0" etiqueta="Precio de compra" :valor="$material->precio_compra" ayuda="Por cada metro, rollo o unidad que compras." required />
                <x-campo nombre="unidad_compra" etiqueta="El precio es por" :valor="$material->unidad_compra?->value" :opciones="$unidades" required />
                <x-campo nombre="cm_por_rollo" tipo="number" step="0.01" min="0.01" etiqueta="Centímetros por rollo" :valor="$material->cm_por_rollo" ayuda="Solo si lo compras por rollos. Un rollo de 50 metros trae 5000 cm." />
            </div>
        </x-tarjeta>

        @unless ($material->exists)
            <x-tarjeta titulo="Lo que tienes hoy">
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-campo nombre="existencia_inicial" tipo="number" step="0.01" min="0" etiqueta="Cantidad" ayuda="Déjala vacía si aún no tienes este material." />
                    <x-campo nombre="unidad_inicial" etiqueta="Unidad" :opciones="$unidades" />
                </div>
            </x-tarjeta>
        @endunless

        <div class="flex flex-wrap gap-2">
            <x-boton type="submit">Guardar</x-boton>
            <x-boton :href="$material->exists ? route('materiales.show', $material) : route('materiales.index')" variante="secundario" data-cancelar>Cancelar</x-boton>
        </div>
    </form>
</x-layouts.app>
