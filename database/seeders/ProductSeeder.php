<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::create([
            'name' => 'Mie Goreng',
            'price' => 15000,
            'category_id' => 1
        ]);
        Product::create([
            'name' => 'Mie Kuah',
            'price' => 15000,
            'category_id' => 1
        ]);
        Product::create([
            'name' => 'Siomay',
            'price' => 10000,
            'category_id' => 2
        ]);
        Product::create([
            'name' => 'Dumpling',
            'price' => 12000,
            'category_id' => 2
        ]);
        Product::create([
            'name' => 'Es Campur',
            'price' => 8000,
            'category_id' => 3
        ]);
        Product::create([
            'name' => 'Es Buah',
            'price' => 10000,
            'category_id' => 3
        ]);
        Product::create([
            'name' => 'Teh Manis',
            'price' => 5000,
            'category_id' => 4
        ]);
        Product::create([
            'name' => 'Kopi Hitam',
            'price' => 7000,
            'category_id' => 4
        ]);
    }
}
