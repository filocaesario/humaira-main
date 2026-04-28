<x-admin-layout>
    <x-slot name="header">
        {{ __('Edit Menu: ') }} <span class="font-mono text-terracotta-600">{{ $product->name }}</span>
    </x-slot>

    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            
            <div class="mb-6">
                <a href="{{ route('admin.products.index') }}" class="inline-flex items-center text-coffee-600 hover:text-terracotta-500 font-medium transition">
                    <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Kembali ke Daftar Menu
                </a>
            </div>

            <div class="bg-white overflow-hidden shadow-xl sm:rounded-xl border border-coffee-900/10 relative">
                
                <div class="h-1.5 bg-terracotta-500 w-full"></div>

                <div class="p-8">
                    <div class="mb-6 border-b border-coffee-100 pb-4">
                        <h3 class="text-lg font-serif font-bold text-coffee-900">Perbarui Menu</h3>
                        <p class="text-sm text-gray-500">Sesuaikan informasi makanan atau minuman Anda.</p>
                    </div>

                    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT') 

                        <div class="mb-6">
                            <label for="category_id" class="block text-sm font-bold text-coffee-800 mb-2">Kategori</label>
                            <select id="category_id" name="category_id" class="focus:ring-terracotta-500 focus:border-terracotta-500 block w-full rounded-lg border-coffee-200 bg-cream-50 py-3 text-coffee-900" required>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-6">
                            <label for="name" class="block text-sm font-bold text-coffee-800 mb-2">Nama Menu</label>
                            <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}" class="focus:ring-terracotta-500 focus:border-terracotta-500 block w-full rounded-lg border-coffee-200 bg-cream-50 py-3 text-coffee-900 placeholder-gray-400" placeholder="Contoh: Kopi Susu Gula Aren" required>
                        </div>

                        <div class="mb-6">
                            <label for="description" class="block text-sm font-bold text-coffee-800 mb-2">Deskripsi</label>
                            <textarea id="description" name="description" rows="3" class="focus:ring-terracotta-500 focus:border-terracotta-500 block w-full rounded-lg border-coffee-200 bg-cream-50 py-3 text-coffee-900 placeholder-gray-400" placeholder="Jelaskan rasa dan komposisi...">{{ old('description', $product->description) }}</textarea>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label for="price" class="block text-sm font-bold text-coffee-800 mb-2">Harga (Rp)</label>
                                <div class="relative rounded-md shadow-sm">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <span class="text-gray-500 sm:text-sm">Rp</span>
                                    </div>
                                    <input type="number" id="price" name="price" value="{{ old('price', $product->price) }}" class="focus:ring-terracotta-500 focus:border-terracotta-500 block w-full pl-10 rounded-lg border-coffee-200 bg-cream-50 py-3 text-coffee-900" placeholder="0" required min="0">
                                </div>
                            </div>

                            <div>
                                <label for="stock_status" class="block text-sm font-bold text-coffee-800 mb-2">Status Stok</label>
                                <select id="stock_status" name="stock_status" class="focus:ring-terracotta-500 focus:border-terracotta-500 block w-full rounded-lg border-coffee-200 bg-cream-50 py-3 text-coffee-900" required>
                                    <option value="available" {{ $product->stock_status == 'available' ? 'selected' : '' }}>Tersedia</option>
                                    <option value="sold_out" {{ $product->stock_status == 'sold_out' ? 'selected' : '' }}>Habis</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-6">
                            <label for="image" class="block text-sm font-bold text-coffee-800 mb-2">Foto Menu</label>
                            
                            @if ($product->image)
                                <div class="mb-3">
                                    <img src="{{ Storage::url($product->image) }}" alt="Preview" class="h-32 w-32 object-cover rounded-lg border border-coffee-200 shadow-sm">
                                </div>
                            @endif

                            <div class="flex items-center justify-center w-full">
                                <label for="image" class="flex flex-col items-center justify-center w-full h-32 border-2 border-coffee-300 border-dashed rounded-lg cursor-pointer bg-cream-50 hover:bg-coffee-50 transition">
                                    <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                        <svg class="w-8 h-8 mb-3 text-coffee-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 16">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 13h3a3 3 0 0 0 0-6h-.025A5.56 5.56 0 0 0 16 6.5 5.5 5.5 0 0 0 5.207 5.021C5.137 5.017 5.071 5 5 5a4 4 0 0 0 0 8h2.167M10 15V6m0 0L8 8m2-2 2 2"/>
                                        </svg>
                                        <p class="mb-2 text-sm text-coffee-600"><span class="font-bold">Klik untuk ganti foto</span></p>
                                        <p class="text-xs text-coffee-500">PNG, JPG atau WEBP (Maks. 2MB)</p>
                                    </div>
                                    <input id="image" name="image" type="file" class="hidden" />
                                </label>
                            </div>
                        </div>

                        <div class="flex items-center justify-end space-x-3 mt-8 pt-6 border-t border-coffee-100">
                            <a href="{{ route('admin.products.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-coffee-200 rounded-lg font-semibold text-xs text-coffee-600 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-coffee-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">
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