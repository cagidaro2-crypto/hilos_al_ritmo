<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Iniciar sesión | {{ config('app.name') }}</title>

        <x-tema />
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="cielo flex min-h-screen flex-col font-sans text-texto antialiased">
        <div class="flex items-center justify-end px-6 py-4">
            <x-boton-tema />
        </div>

        <main class="flex flex-1 items-start justify-center px-4 py-6 sm:items-center">
            <form method="POST" action="{{ route('login.store') }}" class="flex w-full max-w-md flex-col gap-5 rounded-2xl border border-borde bg-panel p-6 sm:p-8">
                @csrf
                <a href="{{ route('portada') }}" class="mx-auto rounded-full"><x-logo class="w-44" /></a>
                <h1 class="font-titulo text-2xl font-bold text-tinta">Iniciar sesión</h1>

                <x-campo nombre="email" tipo="email" etiqueta="Correo electrónico" autocomplete="username" required autofocus />
                <x-campo nombre="password" tipo="password" etiqueta="Contraseña" autocomplete="current-password" required />

                <label class="flex min-h-11 items-center gap-3 text-sm">
                    <input type="checkbox" name="remember" value="1" class="size-5 accent-boton">
                    Mantener la sesión abierta
                </label>

                <x-boton type="submit">Entrar</x-boton>
            </form>
        </main>
    </body>
</html>
