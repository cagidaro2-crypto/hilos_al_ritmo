<x-layouts.app titulo="Componentes">
    <x-encabezado titulo="Componentes de la interfaz" descripcion="Piezas que usarán todos los módulos. Los textos y cifras de esta página son ejemplos, no datos del negocio.">
        <x-slot:acciones>
            <x-boton icono="plus" data-abrir-modal="modal-ejemplo">Abrir modal</x-boton>
        </x-slot:acciones>
    </x-encabezado>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        <x-estadistica etiqueta="Hilo chino lila (ejemplo)" valor="557 cm" icono="boxes" detalle="Antes de producir" />
        <x-estadistica etiqueta="Consumo (ejemplo)" valor="270 cm" icono="hammer" detalle="3 hebras de 90 cm" />
        <x-estadistica etiqueta="Restante (ejemplo)" valor="287 cm" icono="package" detalle="Después de una manilla" />
    </div>

    <div class="grid items-start gap-6 lg:grid-cols-2">
        <x-tarjeta titulo="Botones y estados">
            <div class="flex flex-wrap gap-2">
                <x-boton>Guardar</x-boton>
                <x-boton variante="secundario">Cancelar</x-boton>
                <x-boton variante="peligro">Eliminar</x-boton>
                <x-boton disabled>No disponible</x-boton>
            </div>
            <div class="flex flex-wrap gap-2">
                <x-insignia tipo="exito">Disponible</x-insignia>
                <x-insignia tipo="aviso">Stock bajo</x-insignia>
                <x-insignia tipo="error">Agotado</x-insignia>
                <x-insignia tipo="marca">En producción</x-insignia>
                <x-insignia>Inactivo</x-insignia>
            </div>
            <x-alerta tipo="exito">El material se guardó.</x-alerta>
            <x-alerta tipo="aviso">Queda poco hilo lila.</x-alerta>
            <x-alerta tipo="error">Faltan 43 cm de hilo lila para esta producción.</x-alerta>
        </x-tarjeta>

        <x-tarjeta titulo="Formulario">
            <x-campo nombre="nombre" etiqueta="Nombre del material" placeholder="Hilo chino lila" required />
            <x-campo nombre="unidad" etiqueta="Unidad de medida" :opciones="['cm' => 'Centímetros', 'm' => 'Metros', 'unidad' => 'Unidades', 'rollo' => 'Rollos']" />
            <x-campo nombre="notas" etiqueta="Observaciones" tipo="textarea" ayuda="Opcional" />
        </x-tarjeta>
    </div>

    <x-tabla :columnas="['Material', 'Existencia', 'Estado']" descripcion="Tabla de ejemplo">
        <tr><td>Hilo chino lila</td><td class="tabular-nums">557 cm</td><td><x-insignia tipo="exito">Disponible</x-insignia></td></tr>
        <tr><td>Broches</td><td class="tabular-nums">4 unidades</td><td><x-insignia tipo="aviso">Stock bajo</x-insignia></td></tr>
    </x-tabla>

    <x-modal id="modal-ejemplo" titulo="Ventana de ejemplo">
        <p>Se cierra con los botones, con Escape o al hacer clic fuera.</p>
        <x-slot:acciones>
            <x-boton variante="secundario" data-cerrar-modal>Cerrar</x-boton>
        </x-slot:acciones>
    </x-modal>
</x-layouts.app>
