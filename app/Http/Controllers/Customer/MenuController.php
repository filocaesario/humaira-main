<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Table;
use App\Models\Category;
use App\Models\Promotion;

class MenuController extends Controller
{
    public function show(Request $request, Table $table, Category $category = null)
    {
        // 1. Simpan ID Meja ke dalam Session
        // Ini adalah langkah KUNCI. Kita "mengingat" user ini ada di meja mana.
        $request->session()->put('table_id', $table->id);

        // 2. Ambil semua Kategori
        $categories = Category::all();

        // 3. Jika ada kategori yang dipilih, filter produk berdasarkan kategori tersebut
        if ($category) {
            $category->load(['products' => function ($query) {
                $query->where('stock_status', 'available');
            }]);
            $categories = collect([$category]); // Buat collection dengan kategori yang dipilih
        } else {
            // Ambil semua Kategori beserta Produk di dalamnya
            // 'with('products')' adalah Eager Loading,
            // mengambil produk yang 'stock_status' nya 'available'
            $categories = Category::with(['products' => function ($query) {
                $query->where('stock_status', 'available');
            }])->get();
        }

        // 4. Ambil promo aktif untuk banner
        $activePromotions = Promotion::active()->with('discount')->get();

        // 5. Tampilkan view dan kirim datanya
        return view('customer.menu', [
            'table' => $table,
            'categories' => $categories,
            'selectedCategory' => $category,
            'activePromotions' => $activePromotions,
        ]);
    }
}
