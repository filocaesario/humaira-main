<x-admin-layout>
    <x-slot name="header">
        {{ __('Daftar Pesanan Masuk') }}
    </x-slot>

    <div class="py-6">
        <div class="max-w-full mx-auto sm:px-6 lg:px-8">
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-coffee-200 flex items-center">
                    <div class="p-3 rounded-full bg-coffee-100 text-coffee-900">
                        <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-gray-500 text-sm">Total Pesanan</p>
                        <h3 class="text-2xl font-bold text-coffee-900">{{ $orders->total() }}</h3>
                    </div>
                </div>
                </div>

            <div class="bg-white overflow-hidden shadow-lg sm:rounded-xl border border-coffee-900/10">
                
                <div class="px-6 py-4 border-b border-coffee-200 bg-cream-100 flex justify-between items-center">
                    <h3 class="font-serif font-bold text-lg text-coffee-900">Data Pesanan Terbaru</h3>
                    </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-coffee-200">
                        <thead class="bg-coffee-900">
                            <tr>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-cream-100 uppercase tracking-wider">
                                    Kode Order
                                </th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-cream-100 uppercase tracking-wider">
                                    Meja
                                </th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-cream-100 uppercase tracking-wider">
                                    Total
                                </th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-cream-100 uppercase tracking-wider">
                                    Status Bayar
                                </th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-cream-100 uppercase tracking-wider">
                                    Status Order
                                </th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-cream-100 uppercase tracking-wider">
                                    Waktu
                                </th>
                                <th scope="col" class="relative px-6 py-4">
                                    <span class="sr-only">Aksi</span>
                                </th>
                            </tr>
                        </thead>

                        <tbody class="bg-white divide-y divide-coffee-100">
                            @forelse ($orders as $order)
                                <tr class="hover:bg-cream-50 transition duration-150 ease-in-out">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-bold text-coffee-900 font-mono">{{ $order->order_code }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-700 font-medium">{{ $order->table->name }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-bold text-coffee-900">
                                            Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if ($order->payment_status == 'paid')
                                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800 border border-green-200">
                                                Lunas
                                            </span>
                                        @else
                                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800 border border-yellow-200">
                                                Belum Bayar
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @php
                                            $statusColors = [
                                                'new' => 'bg-blue-100 text-blue-800 border-blue-200',
                                                'processing' => 'bg-orange-100 text-orange-800 border-orange-200',
                                                'completed' => 'bg-gray-100 text-gray-800 border-gray-200',
                                                'cancelled' => 'bg-red-100 text-red-800 border-red-200',
                                            ];
                                            $badgeClass = $statusColors[$order->order_status] ?? 'bg-gray-100 text-gray-800';
                                        @endphp
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full border {{ $badgeClass }}">
                                            {{ ucfirst($order->order_status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $order->created_at->format('d M Y') }}
                                        <span class="text-xs block text-gray-400">{{ $order->created_at->format('H:i') }} WIB</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <a href="{{ route('admin.orders.show', $order->id) }}" class="inline-flex items-center px-3 py-1 bg-white border border-coffee-200 rounded-md font-semibold text-xs text-coffee-700 uppercase tracking-widest shadow-sm hover:bg-coffee-50 focus:outline-none focus:ring-2 focus:ring-terracotta-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-10 text-center">
                                        <div class="flex flex-col items-center justify-center">
                                            <svg class="h-12 w-12 text-coffee-200 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                            <p class="text-gray-500 font-medium">Belum ada pesanan masuk hari ini.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($orders->hasPages())
                    <div class="px-6 py-4 border-t border-coffee-100 bg-cream-50">
                        {{ $orders->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-admin-layout>