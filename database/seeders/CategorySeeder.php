<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category; // <-- JANGAN LUPA import Model

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::create(['name' => 'MIE']);
        Category::create(['name' => 'DIMSUM']);
        Category::create(['name' => 'ES BUAH']);
        Category::create(['name' => 'BEVERAGE']);
    }
}
