@php($titulo = $usuario->exists ? 'Editar usuario' : 'Nuevo usuario')

<x-layouts.app :titulo="$titulo">
    <x-encabezado :titulo="$titulo" />

    <form method="POST" action="{{ $usuario->exists ? route('usuarios.update', $usuario) : route('usuarios.store') }}" class="flex max-w-3xl flex-col gap-6">
        @csrf
        @if ($usuario->exists)
            @method('PUT')
        @endif

        <x-tarjeta titulo="Datos de la cuenta">
            <div class="grid gap-4 sm:grid-cols-2">
                <x-campo nombre="name" etiqueta="Nombre" :valor="$usuario->name" autocomplete="off" required />
                <x-campo nombre="email" tipo="email" etiqueta="Correo electrónico" :valor="$usuario->email" autocomplete="off" required />
                <x-campo nombre="password" tipo="password" etiqueta="Contraseña" :ayuda="$usuario->exists ? 'Déjala vacía para no cambiarla.' : 'Mínimo 8 caracteres.'" autocomplete="new-password" />
                <x-campo nombre="password_confirmation" tipo="password" etiqueta="Repite la contraseña" autocomplete="new-password" />
                <x-campo nombre="rol_id" etiqueta="Rol" :valor="$usuario->rol_id" :opciones="$roles" required />
            </div>
            <label class="flex min-h-11 items-center gap-3 text-sm">
                <input type="checkbox" name="activo" value="1" class="size-5 accent-boton" @checked($errors->any() ? old('activo') : $usuario->activo)>
                Cuenta activa: puede iniciar sesión
            </label>
        </x-tarjeta>

        <x-tarjeta titulo="Permisos">
            <p class="text-sm text-suave">Solo cuentan para el rol Usuario. El administrador siempre tiene acceso a todo.</p>
            <fieldset class="grid gap-x-4 sm:grid-cols-2">
                <legend class="sr-only">Permisos autorizados</legend>
                @foreach ($permisos as $permiso)
                    <label class="flex min-h-11 items-center gap-3 text-sm">
                        <input type="checkbox" name="permisos[]" value="{{ $permiso->id }}" class="size-5 shrink-0 accent-boton" @checked(in_array($permiso->id, $errors->any() ? old('permisos', []) : $asignados))>
                        {{ $permiso->descripcion }}
                    </label>
                @endforeach
            </fieldset>
        </x-tarjeta>

        <div class="flex flex-wrap gap-2">
            <x-boton type="submit">{{ $usuario->exists ? 'Guardar cambios' : 'Crear usuario' }}</x-boton>
            <x-boton :href="route('usuarios.index')" variante="secundario" data-cancelar>Cancelar</x-boton>
        </div>
    </form>
</x-layouts.app>
