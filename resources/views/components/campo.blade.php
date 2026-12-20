@props(['nombre', 'etiqueta', 'tipo' => 'text', 'valor' => null, 'ayuda' => null, 'opciones' => null, 'vacia' => 'Selecciona una opción'])

@php
    // detalles[0][cantidad] en el formulario es detalles.0.cantidad en los errores.
    $clave = str_replace(['[', ']'], ['.', ''], $nombre);
    $hayError = $errors->has($clave);
    $descrito = collect([$ayuda ? "{$nombre}-ayuda" : null, $hayError ? "{$nombre}-error" : null])->filter()->implode(' ');
    $actual = old($clave, $valor);
    $control = $attributes->merge([
        'id' => $nombre,
        'name' => $nombre,
        'aria-invalid' => $hayError ? 'true' : null,
        'aria-describedby' => $descrito ?: null,
        'class' => 'min-h-11 w-full rounded-lg border bg-campo px-3 py-2 text-base text-texto placeholder:text-suave sm:text-sm '.($hayError ? 'border-error' : 'border-borde-campo'),
    ]);
@endphp

<div class="flex flex-col gap-1.5">
    <label for="{{ $attributes->get('id', $nombre) }}" class="text-sm font-medium text-texto">
        {{ $etiqueta }}
        @if ($attributes->has('required'))<span class="text-error" aria-hidden="true">*</span>@endif
    </label>

    @if ($opciones !== null)
        <select {{ $control }}>
            <option value="">{{ $vacia }}</option>
            @foreach ($opciones as $opcion => $texto)
                <option value="{{ $opcion }}" @selected((string) $opcion === (string) $actual)>{{ $texto }}</option>
            @endforeach
        </select>
    @elseif ($tipo === 'textarea')
        <textarea rows="3" {{ $control }}>{{ $actual }}</textarea>
    @else
        <input type="{{ $tipo }}" @unless (in_array($tipo, ['password', 'file'])) value="{{ $actual }}" @endunless {{ $control }}>
    @endif

    @if ($ayuda)
        <p id="{{ $nombre }}-ayuda" class="text-sm text-suave">{{ $ayuda }}</p>
    @endif
    @error($clave)
        <p id="{{ $nombre }}-error" class="text-sm text-error">{{ $message }}</p>
    @enderror
</div>
