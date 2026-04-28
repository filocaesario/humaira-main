<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema; // <-- IMPORT INI

// IMPORT SEMUA MODEL YANG TERKAIT
use App\Models\Table;
use App\Models\Category;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;


class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Nonaktifkan pengecekan foreign key
        Schema::disableForeignKeyConstraints();

        // 2. Hapus data (truncate) DENGAN URUTAN YANG BENAR
        // (Dimulai dari tabel 'anak' ke 'induk')
        OrderItem::truncate();
        Order::truncate();
        Product::truncate();
        Category::truncate();
        Table::truncate();
        User::truncate(); // <-- TAMBAHKAN INI

        // 3. Aktifkan kembali foreign key
        Schema::enableForeignKeyConstraints();

        // 4. Panggil seeder untuk MENGISI data
        // (Sekarang aman karena tabel sudah kosong)
        $this->call([
            TableSeeder::class,
            CategorySeeder::class,
            ProductSeeder::class,
            UserSeeder::class, // <-- TAMBAHKAN INI
            ReviewSeeder::class,
            DiscountSeeder::class,
            PromotionSeeder::class,
        ]);
    }
}
