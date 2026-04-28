<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PromotionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $promotions = [
            [
                'name' => 'Promo Hari Ini - Diskon Kopi',
                'description' => 'Nikmati diskon spesial untuk semua jenis kopi hari ini!',
                'discount_id' => 1, // Diskon Kopi 20%
                'start_date' => now(),
                'end_date' => now()->addDays(1),
                'active' => true,
            ],
            [
                'name' => 'Weekend Special - Diskon Makanan',
                'description' => 'Diskon spesial untuk semua menu makanan selama akhir pekan.',
                'discount_id' => 2, // Diskon Makanan 15%
                'start_date' => now(),
                'end_date' => now()->addDays(2),
                'active' => true,
            ],
            [
                'name' => 'Grand Opening Promo',
                'description' => 'Selamat datang di kafe kami! Diskon Rp 5000 untuk semua pesanan.',
                'discount_id' => 3, // Diskon Tetap Rp 5000
                'start_date' => now(),
                'end_date' => now()->addDays(30),
                'active' => true,
            ],
        ];

        foreach ($promotions as $promotion) {
            \App\Models\Promotion::create($promotion);
        }
    }
}
