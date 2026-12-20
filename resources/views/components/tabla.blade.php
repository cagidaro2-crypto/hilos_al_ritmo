@props(['columnas', 'descripcion'])

<div tabindex="0" role="region" aria-label="{{ $descripcion }}" {{ $attributes->merge(['class' => 'overflow-x-auto rounded-xl border border-borde bg-panel']) }}>
    <table class="w-full text-left text-sm [&_td]:px-4 [&_td]:py-3 [&_th]:px-4 [&_th]:py-3">
        <caption class="sr-only">{{ $descripcion }}</caption>
        <thead class="border-b border-borde bg-realce-suave text-suave">
            <tr>
                @foreach ($columnas as $columna)
                    <th scope="col" class="font-medium whitespace-nowrap">{{ $columna }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody class="divide-y divide-linea">{{ $slot }}</tbody>
    </table>
</div>
