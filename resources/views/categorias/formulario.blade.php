@php($titulo = $categoria->exists ? 'Editar categoría' : 'Nueva categoría')

<x-layouts.app :titulo="$titulo">
    <x-encabezado :titulo="$titulo" />

    <x-formulario :modelo="$categoria" ruta="categorias">
        <x-campo nombre="nombre" etiqueta="Nombre" :valor="$categoria->nombre" maxlength="100" required />
        <x-campo nombre="clasificacion" etiqueta="Clasificación" :valor="$categoria->clasificacion?->value" :opciones="$opciones" required />
        <x-campo nombre="descripcion" etiqueta="Descripción" :valor="$categoria->descripcion" maxlength="255" />
    </x-formulario>
</x-layouts.app>
