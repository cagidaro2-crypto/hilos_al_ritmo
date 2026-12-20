@php($titulo = $cliente->exists ? 'Editar cliente' : 'Nuevo cliente')

<x-layouts.app :titulo="$titulo">
    <x-encabezado :titulo="$titulo" />

    <x-formulario :modelo="$cliente" ruta="clientes">
        <x-campo nombre="nombre" etiqueta="Nombre completo" :valor="$cliente->nombre" maxlength="120" required />
        <x-campo nombre="telefono" tipo="tel" etiqueta="Teléfono" :valor="$cliente->telefono" maxlength="30" />
        <x-campo nombre="correo" tipo="email" etiqueta="Correo electrónico" :valor="$cliente->correo" />
        <x-campo nombre="direccion" etiqueta="Dirección" :valor="$cliente->direccion" />
        <x-campo nombre="observaciones" tipo="textarea" etiqueta="Observaciones" :valor="$cliente->observaciones" />
    </x-formulario>
</x-layouts.app>
