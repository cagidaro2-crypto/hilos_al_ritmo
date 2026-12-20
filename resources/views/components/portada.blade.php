@use('Illuminate\Support\Facades\Storage')
@props(['diseno'])

@if ($foto = $diseno->fotos->first())
    <img src="{{ Storage::disk('public')->url($foto->ruta) }}" alt="" loading="lazy" class="aspect-[4/3] w-full object-cover">
@else
    <div class="grid aspect-[4/3] w-full place-items-center bg-realce"><x-icono nombre="gem" class="size-10 text-icono" /></div>
@endif
