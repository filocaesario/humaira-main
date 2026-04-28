<x-admin-layout>
    <x-slot name="header">
        {{ __('Detail Pesanan: ') }} <span class="font-mono text-terracotta-600">{{ $order->order_code }}</span>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            
            <div class="mb-6">
                <a href="{{ route('admin.orders') }}" class="inline-flex items-center text-coffee-600 hover:text-terracotta-500 font-medium transition">
                    <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Kembali ke Daftar Pesanan
                </a>
            </div>

            @if (session('success'))
                <div class="mb-6 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded shadow-sm flex items-center">
                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="mb-6 bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded shadow-sm flex items-center">
                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-xl sm:rounded-xl border border-coffee-900/10">
                <div class="bg-coffee-900 px-6 py-4 flex justify-between items-center">
                    <h3 class="text-lg font-serif font-bold text-cream-100">Informasi Pesanan</h3>
                    <span class="text-sm text-coffee-300">{{ $order->created_at->format('d M Y, H:i') }} WIB</span>
                </div>

                <div class="p-6 md:p-8">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        
                        <div class="md:col-span-1 space-y-6 border-b md:border-b-0 md:border-r border-coffee-200 pb-6 md:pb-0 md:pr-6">
                            
                            <div class="bg-cream-100 p-4 rounded-lg border border-coffee-100">
                                <p class="text-xs text-gray-500 uppercase tracking-widest mb-1">Meja</p>
                                <p class="text-2xl font-bold text-coffee-900 mb-4">{{ $order->table->name }}</p>
                                
                                <p class="text-xs text-gray-500 uppercase tracking-widest mb-1">Total Tagihan</p>
                                <p class="text-xl font-bold text-terracotta-600">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                            </div>

                            <div>
                                <h4 class="font-bold text-coffee-900 mb-2">Status Pembayaran</h4>
                                @if ($order->payment_status == 'paid')
                                    <div class="flex items-center text-green-700 bg-green-50 p-3 rounded-lg border border-green-100">
                                        <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        <div>
                                            <p class="font-bold text-sm">LUNAS</p>
                                            <p class="text-xs">Via {{ ucfirst($order->payment_method ?? 'Cash') }}</p>
                                        </div>
                                    </div>
                                @else
                                    <div class="flex items-center text-yellow-800 bg-yellow-50 p-3 rounded-lg border border-yellow-100 mb-4">
                                        <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        <div>
                                            <p class="font-bold text-sm">BELUM DIBAYAR</p>
                                            <p class="text-xs">Menunggu konfirmasi kasir</p>
                                        </div>
                                    </div>

                                    <form action="{{ route('admin.orders.confirm_payment', $order->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-3 bg-green-600 border border-transparent rounded-lg font-bold text-sm text-white hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 shadow-md transition transform hover:-translate-y-0.5" onclick="return confirm('Konfirmasi pembayaran tunai untuk pesanan ini?')">
                                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                            Terima Pembayaran (Cash)
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>

                        <div class="md:col-span-2">
                            <h3 class="text-lg font-bold text-coffee-900 mb-4 border-b border-coffee-100 pb-2">Rincian Menu</h3>
                            
                            <div class="space-y-4">
                                @foreach ($order->items as $item)
                                    <div class="flex justify-between items-start p-3 hover:bg-cream-50 rounded-lg transition border border-transparent hover:border-coffee-100">
                                        <div class="flex-1">
                                            <h4 class="font-bold text-coffee-900 text-base">{{ $item->product->name }}</h4>
                                            <div class="text-sm text-gray-500 mt-1">
                                                <span class="inline-block bg-coffee-100 text-coffee-800 px-2 py-0.5 rounded text-xs font-bold">x {{ $item->quantity }}</span>
                                                <span class="ml-2">@ Rp {{ number_format($item->price_at_purchase, 0, ',', '.') }}</span>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <p class="font-bold text-coffee-900">
                                                Rp {{ number_format($item->quantity * $item->price_at_purchase, 0, ',', '.') }}
                                            </p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="mt-6 pt-4 border-t-2 border-dashed border-coffee-200">
                                <div class="flex justify-between items-center">
                                    <span class="text-lg font-serif font-bold text-coffee-900">Total Akhir</span>
                                    <span class="text-2xl font-bold text-terracotta-600">
                                        Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                
                <div class="bg-gray-50 px-6 py-4 border-t border-gray-100 flex justify-end">
                    <button onclick="window.print()" class="text-coffee-600 hover:text-coffee-900 text-sm font-medium flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                        Cetak Struk
                    </button>
                </div>

            </div>
        </div>
    </div>
</x-admin-layout>