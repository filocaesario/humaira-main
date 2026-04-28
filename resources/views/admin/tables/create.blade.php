<x-admin-layout>
    <x-slot name="header">
        {{ __('Tambah Meja Baru') }}
    </x-slot>

    <div class="py-6">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            
            <div class="mb-6">
                <a href="{{ route('admin.tables.index') }}" class="inline-flex items-center text-coffee-600 hover:text-terracotta-500 font-medium transition">
                    <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Kembali ke Daftar Meja
                </a>
            </div>

            <div class="bg-white overflow-hidden shadow-xl sm:rounded-xl border border-coffee-900/10 relative">
                
                <div class="h-1.5 bg-terracotta-500 w-full"></div>

                <div class="p-8">
                    <div class="mb-6 border-b border-coffee-100 pb-4">
                        <h3 class="text-lg font-serif font-bold text-coffee-900">Registrasi Meja</h3>
                        <p class="text-sm text-gray-500">Masukkan nama meja untuk membuat QR Code otomatis.</p>
                    </div>

                    <form action="{{ route('admin.tables.store') }}" method="POST">
                        @csrf

                        <div class="mb-6">
                            <label for="name" class="block text-sm font-bold text-coffee-800 mb-2">Nama Meja</label>
                            <div class="relative rounded-md shadow-sm">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="w-5 h-5 text-coffee-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                                </div>
                                <input type="text" 
                                       id="name" 
                                       name="name" 
                                       class="focus:ring-terracotta-500 focus:border-terracotta-500 block w-full pl-10 sm:text-sm border-coffee-200 rounded-lg py-3 bg-cream-50 placeholder-gray-400 text-coffee-900" 
                                       placeholder="Contoh: Meja 01, Outdoor 3, VIP" 
                                       required>
                            </div>
                            @error('name')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center justify-end space-x-3 mt-8 pt-6 border-t border-coffee-100">
                            <a href="{{ route('admin.tables.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-coffee-200 rounded-lg font-semibold text-xs text-coffee-600 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-coffee-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">
                                Batal
                            </a>

                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-terracotta-500 border border-transparent rounded-lg font-bold text-xs text-white uppercase tracking-widest shadow-lg hover:bg-terracotta-600 focus:outline-none focus:ring-2 focus:ring-terracotta-500 focus:ring-offset-2 transition ease-in-out duration-150 transform hover:-translate-y-0.5">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                                Simpan Meja
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
        </div>
    </div>
</x-admin-layout>