@props(['periodo'])

<x-campo nombre="desde" tipo="date" etiqueta="Desde" :valor="$periodo->desde->toDateString()" />
<x-campo nombre="hasta" tipo="date" etiqueta="Hasta" :valor="$periodo->hasta->toDateString()" />
