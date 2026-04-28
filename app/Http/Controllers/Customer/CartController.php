<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product; // <-- Import Product
use App\Models\Table;   // <-- Import Table
use Darryldecode\Cart\Facades\CartFacade as Cart; // <-- GANTI JADI INI

class CartController extends Controller
{
    /**
     * Menambah item ke keranjang.
     */
    public function add(Request $request)
    {
        // 1. Validasi input (pastikan product_id dan quantity ada)
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);

        // 2. Ambil data produk dari database
        $product = Product::find($request->product_id);

        // 3. Ambil ID Meja dari session (yang kita set di MenuController)
        $tableId = $request->session()->get('table_id');

        // JIKA TIDAK ADA ID MEJA (misal user akses /cart/add langsung), tolak.
        if (!$tableId) {
            if ($request->header('Accept') === 'application/json') {
                return response()->json(['success' => false, 'message' => 'Sesi meja tidak ditemukan!'], 400);
            }
            return redirect()->back()->with('error', 'Sesi meja tidak ditemukan!');
        }

        // 4. Buat session keranjang yang UNIK untuk meja tersebut
        // Ini PENTING agar keranjang Meja 1 tidak tercampur dengan Meja 2
        Cart::session($tableId);

        // 5. Tambahkan item ke keranjang
        Cart::add([
            'id' => $product->id,
            'name' => $product->name,
            'price' => $product->price,
            'quantity' => $request->quantity,
            'attributes' => [] // Bisa dipakai nanti jika ada (misal: "extra pedas")
        ]);

        // 6. Jika request AJAX, return JSON; else redirect
        if ($request->header('Accept') === 'application/json' || $request->header('X-Requested-With') === 'XMLHttpRequest') {
            return response()->json(['success' => true, 'message' => 'Berhasil ditambahkan ke keranjang!']);
        }

        // Redirect kembali ke halaman menu dengan pesan sukses
        return redirect()->route('customer.menu.show', $tableId)->with('success', 'Berhasil ditambahkan ke keranjang!');
    }


    /**
     * Menampilkan halaman keranjang.
     */
    public function show(Request $request)
    {
        // 1. Ambil ID Meja dari session
        $tableId = $request->session()->get('table_id');

        if (!$tableId) {
            // Jika user belum scan QR, idealnya dilempar ke halaman error
            // Untuk sekarang, kita anggap dia kembali ke root
            return redirect('/')->with('error', 'Silakan scan QR Meja terlebih dahulu.');
        }

        // 2. Ambil info Meja
        $table = Table::find($tableId);

        // 3. Set session keranjang ke meja ini
        Cart::session($tableId);

        // 4. Ambil semua isi keranjang
        $items = Cart::getContent();

        // 5. Ambil total harga
        $total = Cart::getTotal();

        // 6. Tampilkan view keranjang
        return view('customer.cart', [
            'table' => $table,
            'items' => $items,
            'total' => $total
        ]);
    }

    /**
     * Menghapus item dari keranjang.
     */
    public function remove(Request $request)
    {
        $request->validate(['item_id' => 'required']);

        $tableId = $request->session()->get('table_id');
        Cart::session($tableId);

        // Hapus item berdasarkan ID uniknya di keranjang
        Cart::remove($request->item_id);

        return redirect()->route('cart.show')->with('success', 'Item berhasil dihapus.');
    }
}
