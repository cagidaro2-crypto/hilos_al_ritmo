<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name') }}</title>

        <x-tema />
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="cielo flex min-h-screen flex-col font-sans text-texto antialiased">
        <div class="flex justify-end px-6 py-4">
            <x-boton-tema />
        </div>

        <main class="flex flex-1 flex-col items-center justify-center gap-6 px-4 pb-16 text-center">
            <x-logo class="w-72 sm:w-88" />
            <h1 class="font-titulo text-3xl font-bold text-balance text-tinta sm:text-4xl">Tu taller de manillas, en orden</h1>
            <x-boton :href="route('login')" class="min-w-48">Entrar</x-boton>
        </main>
    </body>
</html>
