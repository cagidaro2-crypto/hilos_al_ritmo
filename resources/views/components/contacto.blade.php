@props(['persona'])

<x-tarjeta titulo="Contacto">
    <dl class="grid gap-4 text-sm sm:grid-cols-2">
        @foreach (['Teléfono' => $persona->telefono, 'Correo' => $persona->correo, 'Dirección' => $persona->direccion, 'Observaciones' => $persona->observaciones] as $etiqueta => $valor)
            <div><dt class="text-suave">{{ $etiqueta }}</dt><dd class="font-medium text-tinta">{{ $valor ?? 'Sin registrar' }}</dd></div>
        @endforeach
    </dl>
</x-tarjeta>
