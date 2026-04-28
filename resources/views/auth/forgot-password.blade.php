<x-guest-layout>
    <div class="flex flex-col items-center justify-center min-h-[80vh] px-4">
        
        <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl overflow-hidden border border-coffee-900/10">
            
            <div class="bg-coffee-900 p-6 text-center">
                <div class="flex justify-center mb-2">
                    <div class="bg-coffee-800 p-3 rounded-full">
                        <svg class="w-8 h-8 text-terracotta-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                    </div>
                </div>
                <h2 class="font-serif text-2xl font-bold text-cream-100 tracking-wide">
                    LUPA PASSWORD?
                </h2>
                <p class="text-coffee-200 text-sm mt-1">Jangan khawatir, kami akan bantu.</p>
            </div>

            <div class="p-8">
                
                <div class="mb-6 text-sm text-gray-600 text-center">
                    {{ __('Lupa password Anda? Tidak masalah. Beri tahu kami alamat email Anda dan kami akan mengirimkan tautan reset password.') }}
                </div>

                <x-auth-session-status class="mb-4 text-center" :status="session('status')" />

                <form method="POST" action="{{ route('password.email') }}">
                    @csrf

                    <div class="mb-6">
                        <label for="email" class="block text-sm font-bold text-coffee-800 mb-2">Email Terdaftar</label>
                        <input id="email" class="block w-full rounded-lg border-coffee-200 bg-cream-50 focus:border-terracotta-500 focus:ring-terracotta-500 py-3 text-coffee-900" type="email" name="email" :value="old('email')" required autofocus placeholder="nama@email.com" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <button type="submit" class="w-full bg-terracotta-500 hover:bg-terracotta-600 text-white font-bold py-3 px-4 rounded-lg shadow-md transition duration-300 transform hover:-translate-y-0.5 flex justify-center items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        KIRIM LINK RESET
                    </button>

                    <div class="mt-6 text-center pt-4 border-t border-coffee-100">
                        <a href="{{ route('login') }}" class="text-sm text-coffee-600 hover:text-coffee-900 font-semibold flex items-center justify-center gap-1 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                            Kembali ke Halaman Login
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>