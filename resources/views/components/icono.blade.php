@props(['nombre'])

<i data-lucide="{{ $nombre }}" aria-hidden="true" {{ $attributes->merge(['class' => 'inline-block size-5 shrink-0']) }}></i>
