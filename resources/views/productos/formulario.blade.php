<x-layouts.app titulo="Editar producto">
    <x-encabezado titulo="Editar producto" />

    <x-formulario :modelo="$producto" ruta="productos">
        <x-campo nombre="precio_venta" tipo="number" step="0.01" min="0" etiqueta="Precio de venta" :valor="$producto->precio_venta" ayuda="Las ventas anteriores conservan su precio." required />
        <x-campo nombre="estado" etiqueta="Estado" :valor="$producto->estado->value" :opciones="['activo' => 'Activo', 'inactivo' => 'Inactivo']" ayuda="Un producto inactivo no se puede vender." required />
    </x-formulario>
</x-layouts.app>
