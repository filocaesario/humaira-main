<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Humaira') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Merriweather:wght@400;700&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        @stack('scripts')
    </head>
    <body class="font-sans text-coffee-900 antialiased bg-cream-200">
        
        <div class="min-h-screen flex flex-col justify-between">
            
            <main class="flex-grow">
                {{ $slot }}
            </main>

            <footer class="bg-coffee-900 text-cream-200 py-8 mt-auto border-t-4 border-terracotta-500">
                <div class="max-w-7xl mx-auto px-4 text-center">
                    <p class="font-serif font-bold text-lg mb-2">Humaira</p>
                    <p class="text-xs text-coffee-300">Rasakan kehangatan dalam setiap seduhan.</p>
                    <p class="text-xs text-coffee-400 mt-4">&copy; {{ date('Y') }} All rights reserved.</p>
                </div>
            </footer>
        </div>
    </body>
</html>