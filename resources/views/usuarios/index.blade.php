<x-layouts.app titulo="Usuarios">
    <x-encabezado titulo="Usuarios" descripcion="Quién puede entrar al sistema y qué puede hacer.">
        <x-slot:acciones>
            <x-boton :href="route('usuarios.create')" icono="plus">Nuevo usuario</x-boton>
        </x-slot:acciones>
    </x-encabezado>

    <x-tabla :columnas="['Nombre', 'Correo', 'Rol', 'Permisos', 'Estado', 'Acciones']" descripcion="Usuarios del sistema">
        @foreach ($usuarios as $usuario)
            <tr>
                <td class="font-medium text-tinta">{{ $usuario->name }}</td>
                <td>{{ $usuario->email }}</td>
                <td>{{ $usuario->rol?->nombre ?? 'Sin rol' }}</td>
                <td>{{ $usuario->esAdministrador() ? 'Todos' : $usuario->permisos_count }}</td>
                <td>
                    <x-insignia :tipo="$usuario->activo ? 'exito' : 'neutro'">{{ $usuario->activo ? 'Activo' : 'Inactivo' }}</x-insignia>
                </td>
                <td>
                    <x-boton :href="route('usuarios.edit', $usuario)" variante="secundario" icono="pencil" :aria-label="'Editar a '.$usuario->name">Editar</x-boton>
                </td>
            </tr>
        @endforeach
    </x-tabla>

    {{ $usuarios->links() }}
</x-layouts.app>
