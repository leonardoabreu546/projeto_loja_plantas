<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Loja de Plantas') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-800 antialiased min-h-screen bg-green-50">
        <div class="min-h-screen flex flex-col items-center pt-10 sm:pt-20 px-4">
            <!-- Logo -->
            <div class="mb-8">
                <a href="{{ route('plantas.index') }}" class="inline-block">
                    <x-application-logo class="w-20 h-20 fill-current text-green-600 mx-auto" />
                </a>
            </div>

            <!-- Card -->
            <div class="w-full max-w-md bg-white rounded-xl shadow-sm ring-1 ring-green-100 p-6 sm:p-8">
                @isset($slot)
                    {{ $slot }}
                @else
                    @yield('content')
                @endisset
            </div>

            <!-- Footer links -->
            <div class="mt-6 text-center text-sm text-gray-500">
                <a href="{{ route('plantas.index') }}" class="text-green-600 hover:text-green-800 underline">
                    ← Voltar à loja
                </a>
            </div>
        </div>
    </body>
</html>