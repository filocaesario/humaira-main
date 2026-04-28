<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // <-- Import DB Facade
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Table;
use Darryldecode\Cart\Facades\CartFacade as Cart; // Import Cart

class OrderController extends Controller
{
    /**
     * Menyimpan order baru ke database (Proses Checkout).
     */
    public function store(Request $request)
    {
        // 1. Ambil ID Meja dari session
        $tableId = $request->session()->get('table_id');
        if (!$tableId) {
            return redirect('/')->with('error', 'Sesi meja tidak ditemukan. Silakan scan QR lagi.');
        }

        // 2. Set session keranjang & ambil datanya
        Cart::session($tableId);
        $items = Cart::getContent();
        $total = Cart::getTotal();

        if ($items->isEmpty()) {
            return redirect()->route('customer.menu.show', $tableId)->with('error', 'Keranjang Anda kosong.');
        }

        // 3. Kita gunakan DB Transaction
        // Ini memastikan jika salah satu query gagal, semua akan dibatalkan (rollback)
        // Mencegah data "gantung" (misal Order terbuat, tapi OrderItem gagal)
        try {
            DB::beginTransaction();

            // 4. Buat Order baru di tabel 'orders'
            $order = Order::create([
                'table_id' => $tableId,
                'total_price' => $total,
                'payment_status' => 'pending', // Status awal: Menunggu Pembayaran
                'order_status' => 'new',
                'payment_method' => 'unpaid', // Belum memilih
            ]);

            // 5. Buat Kode Order Unik (misal: KAFE-1001)
            // Kita pakai ID order + prefix agar gampang dicari
            $orderCode = 'KAFE-' . $order->id;
            $order->order_code = $orderCode;
            $order->save();

            // 6. Masukkan semua item di keranjang ke tabel 'order_items'
            foreach ($items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->id,
                    'quantity' => $item->quantity,
                    'price_at_purchase' => $item->price,
                ]);
            }

            // 7. Jika semua berhasil, "commit" transaksi
            DB::commit();

            // 8. Hapus keranjang belanja
            Cart::clear();

            // 9. Arahkan user ke halaman "Struk Digital" / Instruksi Pembayaran
            return redirect()->route('order.show', $order->id);

        } catch (\Exception $e) {
            // 10. Jika ada error, batalkan semua (rollback)
            DB::rollBack();

            // Tampilkan pesan error (bisa dicatat ke log nanti)
            return redirect()->route('cart.show')->with('error', 'Terjadi kesalahan saat checkout: ' . $e->getMessage());
        }
    }

    /**
     * Menampilkan halaman "Struk Digital" / Instruksi Pembayaran.
     */
    public function show(Request $request, Order $order)
    {
        // 1. Ambil ID Meja dari session
        $tableId = $request->session()->get('table_id');

        // 2. Keamanan: Pastikan order ini benar-benar milik meja yang sedang aktif
        if ($order->table_id != $tableId) {
             return redirect('/')->with('error', 'Order tidak valid.');
        }

        // 3. Ambil meja
        $table = Table::find($tableId);

        $order->load(['items', 'items.product']);

        // 4. Tampilkan view
        return view('customer.order_show', [
            'order' => $order,
            'table' => $table
        ]);
    }

    /**
     * Mengembalikan status order sebagai JSON untuk polling.
     */
    public function checkStatus(Order $order)
    {
        // Cukup kembalikan status pembayaran dan status order
        return response()->json([
            'payment_status' => $order->payment_status,
            'order_status' => $order->order_status,
        ]);
    }
}
