<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DiscountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $discounts = [
            [
                'name' => 'Diskon Kopi 20%',
                'type' => 'percentage',
                'value' => 20.00,
                'product_id' => 1, // Kopi spesifik
                'category_id' => null,
                'start_date' => now(),
                'end_date' => now()->addDays(7),
                'active' => true,
            ],
            [
                'name' => 'Diskon Makanan 15%',
                'type' => 'percentage',
                'value' => 15.00,
                'product_id' => null,
                'category_id' => 2, // Kategori makanan
                'start_date' => now(),
                'end_date' => now()->addDays(14),
                'active' => true,
            ],
            [
                'name' => 'Diskon Tetap Rp 5000',
                'type' => 'fixed',
                'value' => 5000.00,
                'product_id' => null,
                'category_id' => null, // Semua produk
                'start_date' => now(),
                'end_date' => now()->addDays(30),
                'active' => true,
            ],
        ];

        foreach ($discounts as $discount) {
            \App\Models\Discount::create($discount);
        }
    }
}
