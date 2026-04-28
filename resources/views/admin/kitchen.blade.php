<x-admin-layout>
    <x-slot name="header">
        {{ __('Monitor Dapur') }}
    </x-slot>

    <div class="py-6">
        <div class="max-w-full mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-6 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded shadow-sm flex items-center animate-pulse">
                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

                <div>
                    <div class="flex items-center justify-between mb-4 bg-red-100 p-3 rounded-lg border border-red-200">
                        <h3 class="text-lg font-bold text-red-800 flex items-center">
                            <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                            Pesanan Baru
                        </h3>
                        <span class="bg-red-600 text-white text-xs font-bold px-2 py-1 rounded-full">{{ $newOrders->count() }}</span>
                    </div>

                    <div class="space-y-4">
                        @forelse ($newOrders as $order)
                            <div class="bg-white p-0 shadow-lg rounded-lg border-2 border-dashed border-red-300 overflow-hidden transform transition hover:-translate-y-1 hover:shadow-xl">
                                <div class="bg-red-50 px-4 py-3 border-b border-red-100 flex justify-between items-center">
                                    <div>
                                        <h4 class="font-bold text-lg text-red-900">{{ $order->table->name }}</h4>
                                        <p class="text-xs text-red-600 font-mono">#{{ $order->order_code }}</p>
                                    </div>
                                    <div class="text-right">
                                        <span class="block text-xs font-bold text-gray-500">{{ $order->created_at->format('H:i') }}</span>
                                        <span class="block text-xs text-red-500 font-semibold">{{ $order->created_at->diffForHumans() }}</span>
                                    </div>
                                </div>

                                <div class="p-4">
                                    <ul class="space-y-2">
                                        @foreach ($order->items as $item)
                                            <li class="flex items-start text-gray-800 border-b border-gray-100 pb-2 last:border-0 last:pb-0">
                                                <span class="font-bold text-lg text-red-600 mr-2 w-8 text-center bg-red-50 rounded">{{ $item->quantity }}x</span>
                                                <span class="font-medium text-base pt-0.5">{{ $item->product->name }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>

                                <div class="bg-gray-50 px-4 py-3 border-t border-gray-100">
                                    <form action="{{ route('admin.orders.update_status', $order->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="order_status" value="processing">
                                        <button type="submit" class="w-full inline-flex justify-center items-center py-2 px-4 border border-transparent shadow-sm text-sm font-bold rounded text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition">
                                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            Mulai Masak
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="bg-white/50 p-6 rounded-lg border border-dashed border-gray-300 text-center">
                                <svg class="w-12 h-12 text-gray-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <p class="text-gray-500 font-medium">Tidak ada pesanan baru.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-4 bg-yellow-100 p-3 rounded-lg border border-yellow-200">
                        <h3 class="text-lg font-bold text-yellow-800 flex items-center">
                            <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Sedang Dibuat
                        </h3>
                        <span class="bg-yellow-600 text-white text-xs font-bold px-2 py-1 rounded-full">{{ $processingOrders->count() }}</span>
                    </div>

                    <div class="space-y-4">
                        @forelse ($processingOrders as $order)
                             <div class="bg-white p-0 shadow rounded-lg border border-yellow-300 overflow-hidden opacity-95">
                                <div class="bg-yellow-50 px-4 py-3 border-b border-yellow-200 flex justify-between items-center">
                                    <div>
                                        <h4 class="font-bold text-lg text-yellow-900">{{ $order->table->name }}</h4>
                                        <p class="text-xs text-yellow-700 font-mono">#{{ $order->order_code }}</p>
                                    </div>
                                    <div class="text-right">
                                        <span class="block text-xs font-bold text-gray-500">{{ $order->updated_at->format('H:i') }}</span>
                                        <span class="block text-xs text-yellow-600 italic">Sedang dimasak...</span>
                                    </div>
                                </div>

                                <div class="p-4 bg-yellow-50/30">
                                    <ul class="space-y-2">
                                        @foreach ($order->items as $item)
                                            <li class="flex items-start text-gray-800 border-b border-yellow-100 pb-2 last:border-0 last:pb-0">
                                                <span class="font-bold text-lg text-yellow-700 mr-2 w-8 text-center bg-yellow-100 rounded">{{ $item->quantity }}x</span>
                                                <span class="font-medium text-base pt-0.5 text-gray-600 line-through decoration-yellow-500 decoration-2">{{ $item->product->name }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>

                                <div class="bg-white px-4 py-3 border-t border-yellow-100">
                                    <form action="{{ route('admin.orders.update_status', $order->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="order_status" value="completed">
                                        <button type="submit" class="w-full inline-flex justify-center items-center py-2 px-4 border border-transparent shadow-sm text-sm font-bold rounded text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition">
                                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                            Selesai & Antar
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="bg-white/50 p-6 rounded-lg border border-dashed border-gray-300 text-center">
                                <svg class="w-12 h-12 text-gray-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                                <p class="text-gray-500 font-medium">Dapur sedang santai.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

            </div>
        </div>
    </div>
    
    <script>
        // Refresh halaman setiap 30 detik agar koki tidak perlu refresh manual
        setTimeout(function(){
           location.reload();
        }, 30000);
    </script>
</x-admin-layout>