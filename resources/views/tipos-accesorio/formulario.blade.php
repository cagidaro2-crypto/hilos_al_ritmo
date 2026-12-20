@php($titulo = $tipo->exists ? 'Editar tipo de accesorio' : 'Nuevo tipo de accesorio')

<x-layouts.app :titulo="$titulo">
    <x-encabezado :titulo="$titulo" />

    <x-formulario :modelo="$tipo" ruta="tipos-accesorio">
        <x-campo nombre="nombre" etiqueta="Nombre" :valor="$tipo->nombre" maxlength="100" required />
    </x-formulario>
</x-layouts.app>
