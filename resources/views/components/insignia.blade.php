@props(['tipo' => 'neutro'])

<span {{ $attributes->class([
    'inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium whitespace-nowrap',
    match ($tipo) {
        'exito' => 'bg-exito-fondo text-exito',
        'aviso' => 'bg-aviso-fondo text-aviso',
        'error' => 'bg-error-fondo text-error',
        'marca' => 'bg-realce text-enlace',
        default => 'bg-realce text-texto',
    },
]) }}>{{ $slot }}</span>
