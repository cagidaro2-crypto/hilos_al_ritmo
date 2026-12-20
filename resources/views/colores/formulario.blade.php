@php($titulo = $color->exists ? 'Editar color' : 'Nuevo color')

<x-layouts.app :titulo="$titulo">
    <x-encabezado :titulo="$titulo" />

    <x-formulario :modelo="$color" ruta="colores">
        <x-campo nombre="nombre" etiqueta="Nombre" :valor="$color->nombre" maxlength="60" required />
        <x-campo nombre="codigo_hex" tipo="color" etiqueta="Muestra del color" :valor="$color->codigo_hex ?? '#B095D5'" class="!h-14 !p-1" required />
    </x-formulario>
</x-layouts.app>
