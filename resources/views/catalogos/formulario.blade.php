@php($encabezado = ($registro->exists ? 'Editar ' : 'Agregar ').$singular)

<x-layouts.app :titulo="$encabezado">
    <x-encabezado :titulo="$encabezado" />

    <x-formulario :modelo="$registro" :ruta="$ruta">
        <x-campo nombre="nombre" etiqueta="Nombre" :valor="$registro->nombre" maxlength="60" required />
        @if ($conEstado)
            <x-campo nombre="activo" etiqueta="Estado" :valor="(int) ($registro->activo ?? true)" :opciones="[1 => 'Activo', 0 => 'Inactivo']" required />
        @endif
    </x-formulario>
</x-layouts.app>
