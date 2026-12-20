@props(['datos'])

<dl class="grid gap-4 text-sm sm:grid-cols-2">
    @foreach (array_filter($datos) as $etiqueta => $valor)
        <div><dt class="text-suave">{{ $etiqueta }}</dt><dd class="font-medium whitespace-pre-line text-tinta">{{ $valor }}</dd></div>
    @endforeach
</dl>
