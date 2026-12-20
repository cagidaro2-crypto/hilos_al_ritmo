@php($titulo = $gasto->exists ? 'Editar gasto' : 'Nuevo gasto')

<x-layouts.app :titulo="$titulo">
    <x-encabezado :titulo="$titulo" />

    <x-formulario :modelo="$gasto" ruta="gastos">
        <x-campo nombre="descripcion" etiqueta="Descripción" :valor="$gasto->descripcion" placeholder="Bolsas para empacar" maxlength="255" required />
        <x-campo nombre="categoria_gasto_id" etiqueta="Categoría" :valor="$gasto->categoria_gasto_id" :opciones="$categorias" required />
        <x-campo nombre="valor" tipo="number" step="0.01" min="0.01" etiqueta="Valor" :valor="$gasto->valor" required />
        <x-campo nombre="fecha" tipo="date" etiqueta="Fecha" :valor="$gasto->fecha->toDateString()" max="{{ now()->toDateString() }}" required />
        <x-campo nombre="observaciones" tipo="textarea" etiqueta="Observaciones" :valor="$gasto->observaciones" />
    </x-formulario>
</x-layouts.app>
