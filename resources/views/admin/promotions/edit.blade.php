<x-admin-layout>
    <x-slot name="header">
        {{ __('Edit Promo: ') }} <span class="font-mono text-terracotta-600">{{ $promotion->name }}</span>
    </x-slot>

    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            
            <div class="mb-6">
                <a href="{{ route('admin.promotions.index') }}" class="inline-flex items-center text-coffee-600 hover:text-terracotta-500 font-medium transition">
                    <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Kembali ke Daftar Promo
                </a>
            </div>

            <div class="bg-white overflow-hidden shadow-xl sm:rounded-xl border border-coffee-900/10 relative">
                
                <div class="h-1.5 bg-terracotta-500 w-full"></div>

                <div class="p-8">
                    <div class="mb-6 border-b border-coffee-100 pb-4">
                        <h3 class="text-lg font-serif font-bold text-coffee-900">Perbarui Detail Promo</h3>
                        <p class="text-sm text-gray-500">Sesuaikan informasi promosi Anda di bawah ini.</p>
                    </div>

                    <form method="POST" action="{{ route('admin.promotions.update', $promotion) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-6">
                            <label for="name" class="block text-sm font-bold text-coffee-800 mb-2">Nama Promo</label>
                            <input type="text" id="name" name="name" value="{{ old('name', $promotion->name) }}" class="focus:ring-terracotta-500 focus:border-terracotta-500 block w-full rounded-lg border-coffee-200 bg-cream-50 py-3 text-coffee-900 placeholder-gray-400" placeholder="Contoh: Diskon Kemerdekaan" required autofocus>
                            @error('name')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-6">
                            <label for="description" class="block text-sm font-bold text-coffee-800 mb-2">Deskripsi Promo</label>
                            <textarea id="description" name="description" rows="3" class="focus:ring-terracotta-500 focus:border-terracotta-500 block w-full rounded-lg border-coffee-200 bg-cream-50 py-3 text-coffee-900 placeholder-gray-400" placeholder="Jelaskan detail promo...">{{ old('description', $promotion->description) }}</textarea>
                            @error('description')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-6">
                            <label for="discount_id" class="block text-sm font-bold text-coffee-800 mb-2">Pilih Diskon</label>
                            <select id="discount_id" name="discount_id" class="focus:ring-terracotta-500 focus:border-terracotta-500 block w-full rounded-lg border-coffee-200 bg-cream-50 py-3 text-coffee-900" required>
                                <option value="">-- Pilih Jenis Diskon --</option>
                                @foreach($discounts as $discount)
                                    <option value="{{ $discount->id }}" {{ old('discount_id', $promotion->discount_id) == $discount->id ? 'selected' : '' }}>
                                        {{ $discount->name }} ({{ $discount->type === 'percentage' ? $discount->value . '%' : 'Rp ' . number_format($discount->value, 0, ',', '.') }} OFF)
                                    </option>
                                @endforeach
                            </select>
                            @error('discount_id')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label for="start_date" class="block text-sm font-bold text-coffee-800 mb-2">Tanggal Mulai</label>
                                <input type="datetime-local" id="start_date" name="start_date" value="{{ old('start_date', \Carbon\Carbon::parse($promotion->start_date)->format('Y-m-d\TH:i')) }}" class="focus:ring-terracotta-500 focus:border-terracotta-500 block w-full rounded-lg border-coffee-200 bg-cream-50 py-3 text-coffee-900" required>
                                @error('start_date')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="end_date" class="block text-sm font-bold text-coffee-800 mb-2">Tanggal Berakhir</label>
                                <input type="datetime-local" id="end_date" name="end_date" value="{{ old('end_date', \Carbon\Carbon::parse($promotion->end_date)->format('Y-m-d\TH:i')) }}" class="focus:ring-terracotta-500 focus:border-terracotta-500 block w-full rounded-lg border-coffee-200 bg-cream-50 py-3 text-coffee-900" required>
                                @error('end_date')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-6 bg-coffee-50 p-4 rounded-lg border border-coffee-100 flex items-center">
                            <input type="checkbox" id="active" name="active" value="1" {{ old('active', $promotion->active) ? 'checked' : '' }} class="h-5 w-5 rounded border-gray-300 text-terracotta-600 focus:ring-terracotta-500 cursor-pointer">
                            <label for="active" class="ml-3 block text-sm font-bold text-coffee-900 cursor-pointer select-none">
                                Promo Aktif
                                <span class="block text-xs font-normal text-gray-500 mt-0.5">Jika dicentang, promo akan langsung berlaku sesuai tanggal.</span>
                            </label>
                        </div>

                        <div class="flex items-center justify-end space-x-3 mt-8 pt-6 border-t border-coffee-100">
                            <a href="{{ route('admin.promotions.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-coffee-200 rounded-lg font-semibold text-xs text-coffee-600 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-coffee-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">
                                Batal
                            </a>
                            
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-terracotta-500 border border-transparent rounded-lg font-bold text-xs text-white uppercase tracking-widest shadow-lg hover:bg-terracotta-600 focus:outline-none focus:ring-2 focus:ring-terracotta-500 focus:ring-offset-2 transition ease-in-out duration-150 transform hover:-translate-y-0.5">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
        </div>
    </div>
</x-admin-layout>