<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Table; // <-- JANGAN LUPA import Model

class TableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buat data baru
        Table::create(['name' => 'Meja 1']);
        Table::create(['name' => 'Meja 2']);
        Table::create(['name' => 'Meja 3']);
        Table::create(['name' => 'Meja 4 (Outdoor)']);
        Table::create(['name' => 'Meja 5 (Outdoor)']);
    }
}