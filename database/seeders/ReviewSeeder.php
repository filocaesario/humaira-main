<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $reviews = [
            [
                'product_id' => 1,
                'user_id' => 1,
                'rating' => 5,
                'comment' => 'Kopi ini sangat enak dan aroma wanginya luar biasa!',
            ],
            [
                'product_id' => 2,
                'user_id' => 1,
                'rating' => 4,
                'comment' => 'Nasi gorengnya gurih dan bumbunya pas.',
            ],
            [
                'product_id' => 1,
                'user_id' => 2,
                'rating' => 5,
                'comment' => 'Favorit saya! Kopi terbaik yang pernah saya coba.',
            ],
            [
                'product_id' => 3,
                'user_id' => 2,
                'rating' => 4,
                'comment' => 'Teh hijau ini segar dan tidak terlalu manis.',
            ],
        ];

        foreach ($reviews as $review) {
            \App\Models\Review::create($review);
        }
    }
}
