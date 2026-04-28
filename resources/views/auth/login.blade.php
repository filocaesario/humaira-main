<x-guest-layout>
    <div class="flex flex-col items-center justify-center min-h-[80vh] px-4">
        
        <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl overflow-hidden border border-coffee-900/10">
            
            <div class="bg-coffee-900 p-6 text-center">
                <h2 class="font-serif text-2xl font-bold text-cream-100 tracking-wide">
                    MASUK KEMBALI
                </h2>
                <p class="text-coffee-200 text-sm mt-1">Nikmati kopi terbaik hari ini</p>
            </div>

            <div class="p-8">
                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-5">
                        <label for="email" class="block text-sm font-bold text-coffee-800 mb-2">Email</label>
                        <input id="email" class="block w-full rounded-lg border-coffee-200 bg-cream-50 focus:border-terracotta-500 focus:ring-terracotta-500 py-3 text-coffee-900" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div class="mb-5">
                        <label for="password" class="block text-sm font-bold text-coffee-800 mb-2">Password</label>
                        <input id="password" class="block w-full rounded-lg border-coffee-200 bg-cream-50 focus:border-terracotta-500 focus:ring-terracotta-500 py-3 text-coffee-900" type="password" name="password" required autocomplete="current-password" />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-between mb-6">
                        <label for="remember_me" class="inline-flex items-center cursor-pointer">
                            <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-terracotta-600 shadow-sm focus:ring-terracotta-500" name="remember">
                            <span class="ml-2 text-sm text-gray-600">Ingat Saya</span>
                        </label>

                        @if (Route::has('password.request'))
                            <a class="text-sm text-coffee-600 hover:text-terracotta-600 font-semibold transition" href="{{ route('password.request') }}">
                                Lupa Password?
                            </a>
                        @endif
                    </div>

                    <button type="submit" class="w-full bg-coffee-900 hover:bg-terracotta-500 text-cream-100 font-bold py-3 px-4 rounded-lg shadow-md transition duration-300 transform hover:-translate-y-0.5">
                        MASUK SEKARANG
                    </button>

                    <div class="mt-6 text-center text-sm text-gray-600">
                        Belum punya akun? 
                        <a href="{{ route('register') }}" class="text-terracotta-600 font-bold hover:underline">
                            Daftar di sini
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>