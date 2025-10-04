<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'PLASTECH') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-earth-800 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-4 sm:pt-6 lg:pt-0 bg-eco-50">
            
            <div class="w-full max-w-sm sm:max-w-md mt-4 sm:mt-6 px-4 sm:px-6 py-4 bg-white/95 backdrop-blur-sm border border-eco-100 shadow-sm overflow-hidden rounded-lg sm:rounded-xl">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
