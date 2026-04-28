<x-admin-layout>
    <x-slot name="header">
        {{ __('Kelola Promo') }}
    </x-slot>

    <div class="py-6">
        <div class="max-w-full mx-auto sm:px-6 lg:px-8">
            
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h3 class="text-lg font-serif font-bold text-coffee-900">Daftar Promo Spesial</h3>
                    <p class="text-sm text-gray-500">Buat penawaran menarik untuk pelanggan Anda.</p>
                </div>
                <a href="{{ route('admin.promotions.create') }}" class="inline-flex items-center px-4 py-2 bg-terracotta-500 hover:bg-terracotta-600 border border-transparent rounded-lg font-bold text-xs text-white uppercase tracking-widest shadow-md hover:shadow-lg transition ease-in-out duration-150 transform hover:-translate-y-0.5">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Tambah Promo Baru
                </a>
            </div>

            @if (session('success'))
                <div class="mb-6 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded shadow-sm flex items-center">
                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-xl sm:rounded-xl border border-coffee-900/10">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-coffee-200">
                        <thead class="bg-coffee-900">
                            <tr>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-cream-100 uppercase tracking-wider">
                                    Nama Promo
                                </th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-cream-100 uppercase tracking-wider">
                                    Diskon
                                </th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-cream-100 uppercase tracking-wider">
                                    Masa Berlaku
                                </th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-cream-100 uppercase tracking-wider">
                                    Status
                                </th>
                                <th scope="col" class="relative px-6 py-4 text-right text-xs font-bold text-cream-100 uppercase tracking-wider">
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-coffee-100">
                            @forelse ($promotions as $promotion)
                                <tr class="hover:bg-cream-50 transition duration-150">
                                    
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-10 w-10 bg-terracotta-100 rounded-full flex items-center justify-center text-terracotta-600">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-bold text-coffee-900">{{ $promotion->name }}</div>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-coffee-900 font-medium">{{ $promotion->discount->name }}</div>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-coffee-100 text-coffee-800">
                                            {{ $promotion->discount->type === 'percentage' ? $promotion->discount->value . '%' : 'Rp ' . number_format($promotion->discount->value, 0, ',', '.') }} OFF
                                        </span>
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">
                                            <span class="font-bold">{{ \Carbon\Carbon::parse($promotion->start_date)->format('d M Y') }}</span>
                                            <span class="text-gray-400 mx-1">&rarr;</span>
                                            <span class="font-bold">{{ \Carbon\Carbon::parse($promotion->end_date)->format('d M Y') }}</span>
                                        </div>
                                        <div class="text-xs text-gray-500 mt-1">
                                            @if(\Carbon\Carbon::now()->between($promotion->start_date, $promotion->end_date))
                                                <span class="text-green-600 font-bold">Sedang Berjalan</span>
                                            @elseif(\Carbon\Carbon::now()->lt($promotion->start_date))
                                                <span class="text-yellow-600">Akan Datang</span>
                                            @else
                                                <span class="text-red-500">Sudah Berakhir</span>
                                            @endif
                                        </div>
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($promotion->active)
                                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800 border border-green-200">
                                                Aktif
                                            </span>
                                        @else
                                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800 border border-gray-200">
                                                Nonaktif
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <div class="flex justify-end space-x-3">
                                            <a href="{{ route('admin.promotions.edit', $promotion) }}" class="text-indigo-600 hover:text-indigo-900 bg-indigo-50 hover:bg-indigo-100 px-3 py-1 rounded transition">
                                                Edit
                                            </a>
                                            <form action="{{ route('admin.promotions.destroy', $promotion) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus promo ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900 bg-red-50 hover:bg-red-100 px-3 py-1 rounded transition">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-10 text-center text-gray-500 bg-gray-50">
                                        <div class="flex flex-col items-center">
                                            <svg class="w-12 h-12 text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"/></svg>
                                            <p class="text-lg font-medium text-gray-900">Belum ada promo yang dibuat.</p>
                                            <p class="text-sm text-gray-500 mb-4">Buat promo pertama Anda untuk menarik lebih banyak pelanggan.</p>
                                            <a href="{{ route('admin.promotions.create') }}" class="text-terracotta-600 hover:text-terracotta-800 font-bold hover:underline">Buat Promo Sekarang &rarr;</a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>