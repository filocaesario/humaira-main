<x-guest-layout>
    <div class="flex flex-col items-center justify-center min-h-[80vh] px-4 py-8">
        
        <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl overflow-hidden border border-coffee-900/10">
            
            <div class="bg-terracotta-500 p-6 text-center">
                <h2 class="font-serif text-2xl font-bold text-white tracking-wide">
                    DAFTAR AKUN
                </h2>
                <p class="text-white/80 text-sm mt-1">Bergabung dengan komunitas Kopi Senja</p>
            </div>

            <div class="p-8">
                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="mb-4">
                        <label for="name" class="block text-sm font-bold text-coffee-800 mb-2">Nama Lengkap</label>
                        <input id="name" class="block w-full rounded-lg border-coffee-200 bg-cream-50 focus:border-terracotta-500 focus:ring-terracotta-500 py-3 text-coffee-900" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div class="mb-4">
                        <label for="email" class="block text-sm font-bold text-coffee-800 mb-2">Email</label>
                        <input id="email" class="block w-full rounded-lg border-coffee-200 bg-cream-50 focus:border-terracotta-500 focus:ring-terracotta-500 py-3 text-coffee-900" type="email" name="email" :value="old('email')" required autocomplete="username" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div class="mb-4">
                        <label for="password" class="block text-sm font-bold text-coffee-800 mb-2">Password</label>
                        <input id="password" class="block w-full rounded-lg border-coffee-200 bg-cream-50 focus:border-terracotta-500 focus:ring-terracotta-500 py-3 text-coffee-900" type="password" name="password" required autocomplete="new-password" />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <div class="mb-6">
                        <label for="password_confirmation" class="block text-sm font-bold text-coffee-800 mb-2">Konfirmasi Password</label>
                        <input id="password_confirmation" class="block w-full rounded-lg border-coffee-200 bg-cream-50 focus:border-terracotta-500 focus:ring-terracotta-500 py-3 text-coffee-900" type="password" name="password_confirmation" required autocomplete="new-password" />
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                    </div>

                    <button type="submit" class="w-full bg-terracotta-500 hover:bg-coffee-900 text-white font-bold py-3 px-4 rounded-lg shadow-md transition duration-300 transform hover:-translate-y-0.5">
                        DAFTAR SEKARANG
                    </button>

                    <div class="mt-6 text-center text-sm text-gray-600">
                        Sudah punya akun? 
                        <a href="{{ route('login') }}" class="text-coffee-900 font-bold hover:underline">
                            Masuk di sini
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>