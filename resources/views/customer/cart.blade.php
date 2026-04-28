<x-guest-layout>
    <x-slot name="header">
        <h2 class="font-serif font-bold text-xl text-coffee-900 leading-tight">
            Keranjang Pesanan
        </h2>
    </x-slot>

    <div class="py-10 bg-cream-200 min-h-screen">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="mb-6">
                <a href="{{ route('customer.menu.show', $table->id) }}" class="inline-flex items-center text-coffee-600 hover:text-terracotta-500 transition font-medium">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                    </svg>
                    Kembali ke Menu
                </a>
            </div>

            @if (session('success'))
                <div class="mb-6 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-r shadow-sm flex justify-between items-center" role="alert">
                    <div>
                        <p class="font-bold">Berhasil</p>
                        <p class="text-sm">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-coffee-900/10 relative">
                
                <div class="h-2 bg-coffee-900 w-full"></div>

                <div class="p-6 md:p-8 bg-cream-100 border-b border-dashed border-coffee-200 flex justify-between items-center flex-wrap gap-4">
                    <div>
                        <h1 class="font-serif text-2xl md:text-3xl font-bold text-coffee-900">Pesanan Anda</h1>
                        <p class="text-coffee-600 text-sm mt-1">Pastikan pesanan sudah sesuai sebelum checkout.</p>
                    </div>
                    <div class="bg-white px-4 py-2 rounded-lg border border-coffee-200 shadow-sm">
                        <span class="text-xs text-gray-500 uppercase tracking-wider block">Meja</span>
                        <span class="font-bold text-xl text-terracotta-500">{{ $table->name }}</span>
                    </div>
                </div>

                <main id="cart-items" class="bg-white">
                    @forelse ($items as $item)
                        <div class="flex items-center p-6 border-b border-dashed border-coffee-100 hover:bg-cream-50 transition duration-150">
                            <div class="flex-grow">
                                <h3 class="text-lg font-bold text-coffee-900 font-serif">{{ $item->name }}</h3>
                                <div class="mt-1 flex items-center text-sm text-gray-500">
                                    <span class="bg-coffee-100 text-coffee-800 px-2 py-0.5 rounded text-xs font-bold mr-2">x {{ $item->quantity }}</span>
                                    <span>@ Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                                </div>
                                <p class="text-lg font-bold text-terracotta-600 mt-2">
                                    Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                                </p>
                            </div>

                            <div class="ml-4">
                                <form action="{{ route('cart.remove') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="item_id" value="{{ $item->id }}">
                                    <button type="submit" class="group p-2 rounded-full hover:bg-red-50 transition border border-transparent hover:border-red-100" title="Hapus Item">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-400 group-hover:text-red-500 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-16 px-6">
                            <div class="bg-cream-100 rounded-full w-24 h-24 flex items-center justify-center mx-auto mb-4">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-coffee-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                            </div>
                            <h3 class="text-xl font-serif font-bold text-coffee-900 mb-2">Keranjang Masih Kosong</h3>
                            <p class="text-gray-500 mb-6">Yuk, pesan kopi atau camilan favoritmu sekarang!</p>
                            <a href="{{ route('customer.menu.show', $table->id) }}" class="inline-block bg-coffee-900 hover:bg-coffee-800 text-white font-bold py-3 px-8 rounded-lg shadow-lg transition duration-200">
                                Buka Menu
                            </a>
                        </div>
                    @endforelse
                </main>

                @if (count($items) > 0)
                    <div class="bg-cream-100 p-6 md:p-8 border-t border-coffee-200">
                        <div class="flex flex-col md:flex-row justify-between items-end md:items-center mb-6 gap-2">
                            <span class="text-gray-600 font-medium">Total Pembayaran:</span>
                            <span class="text-3xl md:text-4xl font-serif font-bold text-coffee-900">
                                Rp {{ number_format($total, 0, ',', '.') }}
                            </span>
                        </div>

                        <form action="{{ route('order.store') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full bg-terracotta-500 hover:bg-terracotta-600 text-white text-lg font-bold py-4 px-6 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition duration-200 flex justify-center items-center gap-2">
                                <span>Proses Pesanan</span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </button>
                        </form>
                        <p class="text-center text-xs text-gray-500 mt-4">
                            Dengan mengklik tombol di atas, pesanan akan langsung dikirim ke dapur.
                        </p>
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-guest-layout>