@props(['movimiento', 'material'])

{{-- El signo acompaña al color para que no dependa solo de él. --}}
<span @class(['font-medium whitespace-nowrap tabular-nums', 'text-exito' => $movimiento->cantidad > 0, 'text-error' => $movimiento->cantidad < 0])>{{ $movimiento->cantidad > 0 ? '+' : '' }}{{ $material->conUnidad($movimiento->cantidad) }}</span>
