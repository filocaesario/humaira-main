<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order; // <-- IMPORT MODEL ORDER

class AdminDashboardController extends Controller
{
    public function showOrders()
    {
        // --- (TAMBAHKAN INI) ---
        // Cek role user yang sedang login
        $userRole = auth()->user()->role;

        // Jika rolenya 'dapur', redirect ke halaman kitchen
        if ($userRole == 'dapur') {
            return redirect()->route('admin.kitchen');
        }

        // --- (AKHIR TAMBAHAN) ---


        // Jika rolenya 'admin' atau 'kasir', jalankan kode di bawah ini
        $orders = Order::with('table')
                        ->latest()
                        ->paginate(20);

        return view('admin.orders', [
            'orders' => $orders
        ]);
    }
    public function showOrderDetail(Order $order)
    {

        $order->load(['items', 'items.product']);

        return view('admin.order_detail', [
            'order' => $order
        ]);
    }
    public function confirmPayment(Request $request, Order $order)
    {

        if ($order->payment_status != 'pending') {
            return redirect()->back()->with('error', 'Pesanan ini sudah dibayar.');
        }

        $order->payment_status = 'paid';
        $order->payment_method = 'cash'; // Kita asumsikan ini dari kasir

        $order->save();

        return redirect()->route('admin.orders.show', $order->id)->with('success', 'Pembayaran berhasil dikonfirmasi!');
    }


    public function showKitchen()
    {
        // Ambil order yang SUDAH DIBAYAR ('paid')
        // dan statusnya MASIH BARU ('new') atau SEDANG DIPROSES ('processing')
        $orders = Order::with('table', 'items', 'items.product')
                        ->where('payment_status', 'paid')
                        ->whereIn('order_status', ['new', 'processing'])
                        ->latest() // Tampilkan yang terbaru di atas
                        ->get();

        // Kita pisahkan untuk ditampilkan di 2 kolom
        $newOrders = $orders->where('order_status', 'new');
        $processingOrders = $orders->where('order_status', 'processing');

        return view('admin.kitchen', [
            'newOrders' => $newOrders,
            'processingOrders' => $processingOrders,
        ]);
    }

    public function updateStatus(Request $request, Order $order)
    {
        // 1. Validasi input
        $request->validate([
            'order_status' => 'required|in:processing,completed',
        ]);

        // 2. Cek keamanan (pastikan order sudah lunas)
        if ($order->payment_status != 'paid') {
            return redirect()->back()->with('error', 'Pesanan ini belum dibayar.');
        }

        // 3. Update status
        $order->order_status = $request->order_status;
        $order->save();

        return redirect()->route('admin.kitchen')->with('success', 'Status pesanan berhasil diupdate!');
    }


}
