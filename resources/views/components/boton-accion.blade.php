@props(['ruta', 'confirmar', 'metodo' => 'POST', 'variante' => 'secundario'])

{{-- Botón que ejecuta una acción después de pedir confirmación. --}}
<form method="POST" action="{{ $ruta }}" data-confirmar="{{ $confirmar }}">
    @csrf
    @method($metodo)
    <x-boton type="submit" :variante="$variante">{{ $slot }}</x-boton>
</form>
