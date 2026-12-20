@use('Illuminate\Support\Facades\Storage')
@props(['diseno'])

@if ($diseno->fotos->isNotEmpty())
    <ul class="grid gap-4 sm:grid-cols-3">
        @foreach ($diseno->fotos as $foto)
            <li><img src="{{ Storage::disk('public')->url($foto->ruta) }}" alt="Foto {{ $loop->iteration }} de {{ $diseno->nombre }}" class="aspect-[4/3] w-full rounded-xl object-cover"></li>
        @endforeach
    </ul>
@endif
