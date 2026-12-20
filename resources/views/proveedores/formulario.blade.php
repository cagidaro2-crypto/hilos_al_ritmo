@php($titulo = $proveedor->exists ? 'Editar proveedor' : 'Nuevo proveedor')

<x-layouts.app :titulo="$titulo">
    <x-encabezado :titulo="$titulo" />

    <x-formulario :modelo="$proveedor" ruta="proveedores">
        <x-campo nombre="nombre" etiqueta="Nombre" :valor="$proveedor->nombre" maxlength="120" required />
        <x-campo nombre="empresa" etiqueta="Empresa" :valor="$proveedor->empresa" maxlength="120" />
        <x-campo nombre="telefono" tipo="tel" etiqueta="Teléfono" :valor="$proveedor->telefono" maxlength="30" />
        <x-campo nombre="correo" tipo="email" etiqueta="Correo electrónico" :valor="$proveedor->correo" />
        <x-campo nombre="direccion" etiqueta="Dirección" :valor="$proveedor->direccion" />
        <x-campo nombre="observaciones" tipo="textarea" etiqueta="Observaciones" :valor="$proveedor->observaciones" />
    </x-formulario>
</x-layouts.app>
