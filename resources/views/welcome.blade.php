<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Humaira') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Merriweather:wght@400;700&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-cream-200 text-coffee-900 font-sans antialiased min-h-screen flex flex-col relative overflow-x-hidden">

        <div class="absolute inset-0 z-0 opacity-10 pointer-events-none" style="background-image: radial-gradient(#8D6E63 1px, transparent 1px); background-size: 20px 20px;"></div>

        <header class="relative z-10 w-full py-6 px-6 lg:px-12 flex justify-between items-center">
            <div class="flex items-center gap-2">
                <svg class="w-8 h-8 text-terracotta-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V7M16 3h-1a2 2 0 00-2 2v1H9V5a2 2 0 00-2-2H6a2 2 0 00-2 2v1h16V5a2 2 0 00-2-2z"></path></svg>
                <span class="font-serif font-bold text-xl tracking-wider text-coffee-900">Humaira</span>
            </div>

            @if (Route::has('login'))
                <nav>
                    @auth
                        <a href="{{ url('/dashboard') }}" class="font-bold text-coffee-700 hover:text-terracotta-600 transition">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="font-bold text-coffee-700 hover:text-terracotta-600 transition px-4 py-2 border border-coffee-200 rounded-full hover:bg-coffee-100">Staff Login</a>
                    @endauth
                </nav>
            @endif
        </header>

        <main class="relative z-10 flex-grow container mx-auto px-4 py-8 flex flex-col items-center">

            <div class="text-center max-w-2xl mb-12">
                <h1 class="text-4xl md:text-5xl font-serif font-bold text-coffee-900 mb-4 leading-tight">
                    Selamat Datang di <br> <span class="text-terracotta-500">Humaira Coffe & Kitchen</span>
                </h1>
                <p class="text-lg text-coffee-600">Silakan pilih meja Anda untuk mulai memesan menu favorit.</p>
            </div>

            <div class="w-full max-w-5xl">
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-xl border border-coffee-100 p-6 md:p-8">

                    <h2 class="text-center font-bold text-xl text-coffee-800 mb-8 border-b border-coffee-100 pb-4">
                        DAFTAR MEJA TERSEDIA
                    </h2>

                    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-4">
                        @php
                            // Ambil data meja langsung di view (untuk landing page sederhana)
                            // Idealnya dikirim dari Controller, tapi ini shortcut untuk welcome.blade.php
                            $tables = App\Models\Table::orderBy('name')->get();
                        @endphp

                        @forelse($tables as $table)
                            <a href="{{ route('customer.menu.show', $table->id) }}"
                               class="group relative flex flex-col items-center justify-center p-4 rounded-xl border-2 transition-all duration-300
                                      {{ strtolower($table->status) == 'available' || strtolower($table->status) == 'kosong'
                                         ? 'bg-cream-50 border-coffee-200 hover:border-terracotta-500 hover:shadow-lg hover:-translate-y-1 cursor-pointer'
                                         : 'bg-gray-100 border-gray-200 opacity-60 cursor-not-allowed pointer-events-none grayscale' }}">

                                <div class="mb-3 p-3 rounded-full bg-white shadow-sm group-hover:bg-terracotta-100 transition">
                                    <svg class="w-8 h-8 {{ strtolower($table->status) == 'available' ? 'text-coffee-600 group-hover:text-terracotta-600' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                    </svg>
                                </div>

                                <span class="font-bold text-coffee-900 group-hover:text-terracotta-600 text-center">
                                    {{ $table->name }}
                                </span>

                                <span class="mt-2 text-[10px] uppercase font-bold px-2 py-0.5 rounded-full
                                    {{ strtolower($table->status) == 'available' ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-500' }}">
                                    {{ strtolower($table->status) == 'available' ? 'KOSONG' : 'TERISI' }}
                                </span>
                            </a>
                        @empty
                            <div class="col-span-full text-center py-12">
                                <p class="text-coffee-500">Belum ada meja yang terdaftar.</p>
                            </div>
                        @endforelse
                    </div>

                </div>
            </div>

        </main>

        <footer class="relative z-10 py-6 text-center text-sm text-coffee-500">
            &copy; {{ date('Y') }} Humaira. All rights reserved.
        </footer>

    </body>
</html>
