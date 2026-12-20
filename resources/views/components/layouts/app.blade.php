@props(['titulo'])

{{-- Una ventana flotante solo necesita el contenido, sin menú ni barra superior. --}}
@if (request()->hasHeader(App\Http\Middleware\RespuestaFlotante::CABECERA))
    {{ $slot }}
@else
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ $titulo }} | {{ config('app.name') }}</title>

        <x-tema />
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="cielo min-h-screen font-sans text-texto antialiased">
        <a href="#contenido" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-lg focus:bg-ventana focus:px-4 focus:py-2">Ir al contenido</a>

        <aside class="fixed inset-y-3 left-3 hidden w-60 flex-col gap-5 overflow-y-auto rounded-2xl border border-borde bg-panel px-3 py-4 lg:flex">
            <a href="{{ route('inicio') }}" class="mx-auto rounded-full"><x-logo class="w-36" /></a>
            <x-menu />
        </aside>

        <dialog id="menu-movil" aria-label="Menú" class="m-0 h-dvh max-h-none w-72 max-w-[85vw] overflow-y-auto bg-ventana px-4 py-6 text-texto backdrop:bg-lila-950/60 lg:hidden">
            <div class="flex flex-col gap-8">
                <div class="flex items-start justify-between">
                    <x-logo class="w-28" />
                    <button type="button" data-cerrar-modal aria-label="Cerrar menú" class="grid size-11 place-items-center rounded-lg text-suave hover:bg-realce">
                        <x-icono nombre="x" />
                    </button>
                </div>
                <x-menu />
            </div>
        </dialog>

        <div class="flex min-h-screen flex-col lg:pl-64">
            <header class="sticky top-0 z-10 flex h-16 items-center gap-3 border-b border-borde bg-cabecera px-4 backdrop-blur-sm sm:px-6 lg:px-8">
                <button type="button" data-abrir-modal="menu-movil" aria-label="Abrir menú" class="-ml-2 grid size-11 place-items-center rounded-lg text-enlace hover:bg-realce lg:hidden">
                    <x-icono nombre="menu" />
                </button>
                <p class="truncate font-medium text-tinta">{{ $titulo }}</p>
                <time datetime="{{ now()->toDateString() }}" class="ml-auto hidden text-sm text-suave sm:block">
                    {{ now()->translatedFormat('j \d\e F \d\e Y') }}
                </time>
                <x-boton-tema class="ml-auto sm:ml-0" />
                @auth
                    <div class="flex items-center gap-2 border-borde sm:border-l sm:pl-4">
                        <p class="hidden text-right text-sm leading-tight md:block">
                            <span class="block font-medium text-tinta">{{ auth()->user()->name }}</span>
                            <span class="text-suave">{{ auth()->user()->rol?->nombre }}</span>
                        </p>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-boton type="submit" variante="secundario" icono="log-out">Salir</x-boton>
                        </form>
                    </div>
                @endauth
            </header>

            <main id="contenido" class="mx-auto flex w-full max-w-7xl flex-1 flex-col gap-8 px-4 py-6 sm:px-6 lg:px-8 lg:py-8">
                @foreach (['exito', 'error'] as $tipo)
                    @if (session($tipo))
                        <x-alerta :tipo="$tipo">{{ session($tipo) }}</x-alerta>
                    @endif
                @endforeach

                {{ $slot }}
            </main>
        </div>

        <x-modal id="formulario-flotante" titulo="Formulario" ancho="max-w-3xl data-detalle:max-w-5xl">
            <div data-cuerpo class="flex min-w-0 flex-col gap-6 [&_form_section]:border-0 [&_form_section]:bg-transparent [&_form_section]:p-0"></div>
        </x-modal>

        <x-modal id="confirmar" titulo="Confirma la acción">
            <p data-mensaje></p>
            <x-slot:acciones>
                <x-boton variante="secundario" data-cerrar-modal>Cancelar</x-boton>
                <x-boton variante="peligro" data-aceptar>Sí, continuar</x-boton>
            </x-slot:acciones>
        </x-modal>
    </body>
</html>
@endif
