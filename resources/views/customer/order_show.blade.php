<x-guest-layout>
    <x-slot name="header">
        <h2 class="font-serif font-bold text-xl text-coffee-900 leading-tight">
            {{ __('Status Pesanan') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-cream-200 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-cream-100 overflow-hidden shadow-xl sm:rounded-2xl border border-coffee-900/10 relative">
                
                <div class="h-2 bg-coffee-900 w-full"></div>

                <div class="bg-white p-8 text-center border-b-2 border-dashed border-coffee-200">
                    <div class="mb-4">
                        <span class="inline-block p-3 rounded-full bg-green-100 text-green-600">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                        </span>
                    </div>
                    <h1 class="font-serif text-3xl font-bold text-coffee-900 mb-2">Pesanan Diterima!</h1>
                    <p class="text-coffee-700">Terima kasih telah memesan di Kopi Senja</p>
                </div>

                <div class="p-8 bg-cream-100">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <div class="space-y-4">
                            <div class="flex justify-between border-b border-coffee-200 pb-2">
                                <span class="text-gray-600">Meja</span>
                                <span class="font-bold text-coffee-900 text-lg">{{ $table->name }}</span>
                            </div>
                            <div class="flex justify-between border-b border-coffee-200 pb-2 items-center">
                                <span class="text-gray-600">Status Bayar</span>
                                @if ($order->payment_status == 'pending')
                                    <span id="payment-status" class="px-3 py-1 rounded-full text-xs font-bold bg-yellow-100 text-yellow-800 border border-yellow-200">
                                        Menunggu Pembayaran
                                    </span>
                                @else
                                    <span id="payment-status" class="px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-800 border border-green-200">
                                        Sudah Dibayar
                                    </span>
                                @endif
                            </div>
                            <div class="flex justify-between border-b border-coffee-200 pb-2 items-center">
                                <span class="text-gray-600">Status Pesanan</span>
                                <span id="order-status" class="font-serif font-bold text-coffee-900 italic">
                                    {{ $order->order_status }}
                                </span>
                            </div>
                        </div>

                        <div class="flex flex-col justify-center items-center bg-white p-6 rounded-xl border border-coffee-200 shadow-sm">
                            <p class="text-xs text-gray-500 uppercase tracking-widest mb-2">Kode Pesanan</p>
                            <h2 class="text-4xl font-black text-terracotta-500 tracking-wider font-mono">{{ $order->order_code }}</h2>
                            <p class="text-xs text-center text-gray-400 mt-2">Tunjukkan ke kasir</p>
                        </div>
                    </div>

                    @if($order->payment_status == 'pending')
                    <div class="mb-8 bg-white p-6 rounded-xl border border-coffee-200">
                        <h3 class="font-serif font-bold text-coffee-900 mb-4 text-lg">Metode Pembayaran</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="p-4 bg-cream-100 rounded-lg border border-coffee-100">
                                <h4 class="font-bold text-coffee-900">Bayar di Kasir</h4>
                                <p class="text-sm text-gray-600 mt-1">Sebutkan kode pesanan di atas kepada kasir.</p>
                            </div>
                            <div class="p-4 bg-cream-100 rounded-lg border border-coffee-100">
                                <h4 class="font-bold text-coffee-900">Bayar Transfer</h4>
                                <ul class="text-sm text-gray-600 mt-1 space-y-1">
                                    <li><strong>BCA:</strong> 123456789 (Kafe QR)</li>
                                    <li><strong>GoPay:</strong> 0812xx (Kafe QR)</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    @endif

                    <div class="bg-white rounded-xl border border-coffee-200 overflow-hidden">
                        <div class="bg-coffee-900 px-6 py-3">
                            <h3 class="text-cream-100 font-serif font-bold">Rincian Menu</h3>
                        </div>
                        <div class="p-6">
                            @foreach ($order->items as $item)
                                <div class="flex justify-between items-center py-3 border-b border-dashed border-gray-200 last:border-0">
                                    <div class="flex flex-col">
                                        <span class="font-bold text-coffee-900">{{ $item->product->name }}</span>
                                        <span class="text-xs text-gray-500">Qty: {{ $item->quantity }}</span>
                                    </div>
                                    <span class="font-bold text-coffee-900">
                                        Rp {{ number_format($item->price_at_purchase * $item->quantity, 0, ',', '.') }}
                                    </span>
                                </div>
                            @endforeach
                            
                            <div class="mt-4 pt-4 border-t-2 border-coffee-900 flex justify-between items-center">
                                <span class="font-serif text-xl font-bold text-coffee-900">Total</span>
                                <span class="font-serif text-2xl font-bold text-terracotta-500">
                                    Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>
                    </div>

                    @if($order->order_status === 'completed' && Auth::check())
                        <div class="mt-10 pt-8 border-t border-coffee-300">
                            <h2 class="font-serif text-2xl font-bold text-coffee-900 mb-6 text-center">Bagaimana Pesanan Anda?</h2>
                            
                            <div class="space-y-6">
                                @foreach($order->items as $item)
                                    @php
                                        $existingReview = $item->product->reviews()->where('user_id', Auth::id())->first();
                                    @endphp
                                    <div class="bg-white p-6 rounded-xl shadow-sm border border-coffee-100">
                                        <div class="flex items-center justify-between mb-4">
                                            <h3 class="font-bold text-lg text-coffee-900">{{ $item->product->name }}</h3>
                                            @if($existingReview)
                                                <span class="text-xs font-bold text-green-600 bg-green-100 px-2 py-1 rounded">Sudah Diulas</span>
                                            @endif
                                        </div>

                                        @if($existingReview)
                                            <form action="{{ route('reviews.update', $existingReview) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="mb-3">
                                                    <label class="block text-sm font-medium text-gray-700 mb-1">Rating</label>
                                                    <select name="rating" class="w-full rounded-md border-gray-300 shadow-sm focus:border-terracotta-500 focus:ring-terracotta-500 bg-cream-100">
                                                        @for($i = 1; $i <= 5; $i++)
                                                            <option value="{{ $i }}" {{ $existingReview->rating == $i ? 'selected' : '' }}>{{ $i }} Bintang</option>
                                                        @endfor
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="block text-sm font-medium text-gray-700 mb-1">Komentar</label>
                                                    <textarea name="comment" class="w-full rounded-md border-gray-300 shadow-sm focus:border-terracotta-500 focus:ring-terracotta-500 bg-cream-100" rows="2">{{ $existingReview->comment }}</textarea>
                                                </div>
                                                <div class="flex gap-2">
                                                    <button type="submit" class="bg-coffee-900 text-white px-4 py-2 rounded-lg text-sm hover:bg-coffee-700 transition">Update</button>
                                                    </div>
                                            </form>
                                            <form action="{{ route('reviews.destroy', $existingReview) }}" method="POST" class="mt-2">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-500 text-sm hover:underline" onclick="return confirm('Hapus ulasan?')">Hapus Ulasan</button>
                                            </form>
                                        @else
                                            <form action="{{ route('reviews.store') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="product_id" value="{{ $item->product->id }}">
                                                <div class="mb-3">
                                                    <label class="block text-sm font-medium text-gray-700 mb-1">Berikan Rating</label>
                                                    <select name="rating" class="w-full rounded-md border-gray-300 shadow-sm focus:border-terracotta-500 focus:ring-terracotta-500 bg-cream-100" required>
                                                        <option value="">Pilih...</option>
                                                        @for($i = 1; $i <= 5; $i++)
                                                            <option value="{{ $i }}">{{ $i }} Bintang</option>
                                                        @endfor
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <textarea name="comment" class="w-full rounded-md border-gray-300 shadow-sm focus:border-terracotta-500 focus:ring-terracotta-500 bg-cream-100" rows="2" placeholder="Tulis komentar..."></textarea>
                                                </div>
                                                <button type="submit" class="w-full bg-terracotta-500 text-white px-4 py-2 rounded-lg font-bold hover:bg-terracotta-600 transition shadow-md">
                                                    Kirim Ulasan
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                </div>
                
                <div class="bg-coffee-900 text-cream-200 text-center p-4 text-sm">
                    <p>&copy; {{ date('Y') }} Kopi Senja. Have a nice coffee!</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        const paymentStatusEl = document.getElementById('payment-status');
        const orderStatusEl = document.getElementById('order-status');
        
        let currentPaymentStatus = '{{ $order->payment_status }}';
        let currentOrderStatus = '{{ $order->order_status }}';
        const checkStatusUrl = "{{ route('order.check_status', $order->id) }}";

        async function fetchStatus() {
            try {
                const response = await fetch(checkStatusUrl);
                const data = await response.json();

                // Logic Update Status Bayar
                if (data.payment_status !== currentPaymentStatus) {
                    currentPaymentStatus = data.payment_status;
                    if (data.payment_status === 'paid') {
                        paymentStatusEl.textContent = 'Sudah Dibayar';
                        // Update Class Tailwind untuk Badge Sukses
                        paymentStatusEl.className = 'px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-800 border border-green-200';
                    }
                }

                // Logic Update Status Order
                if (data.order_status !== currentOrderStatus) {
                    currentOrderStatus = data.order_status;
                    let statusText = data.order_status;

                    // Mapping teks agar lebih user friendly
                    const statusMap = {
                        'new': 'Pesanan Baru',
                        'processing': 'Sedang Disiapkan',
                        'completed': 'Selesai & Diantar'
                    };
                    
                    orderStatusEl.textContent = statusMap[data.order_status] || data.order_status;
                    
                    // Efek visual sederhana saat status berubah
                    orderStatusEl.classList.add('text-terracotta-500');
                    setTimeout(() => orderStatusEl.classList.remove('text-terracotta-500'), 1000);
                }

                if (currentOrderStatus === 'completed') {
                    // Refresh halaman jika selesai untuk memunculkan form review
                    window.location.reload(); 
                }

            } catch (error) {
                console.error('Error polling status:', error);
            }
        }

        // Cek setiap 5 detik
        const pollingInterval = setInterval(fetchStatus, 5000);
    </script>
</x-guest-layout>