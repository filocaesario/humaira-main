<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Password untuk semua akun di bawah adalah "password"

        // 1. Akun Super Admin
        User::create([
            'name' => 'Admin Utama',
            'email' => 'admin@kafe.com',
            'role' => 'admin', // Role baru: ADMIN
            'password' => Hash::make('password')
        ]);

        // 2. Akun Kasir
        User::create([
            'name' => 'Staf Kasir',
            'email' => 'kasir@kafe.com',
            'role' => 'kasir',
            'password' => Hash::make('password')
        ]);

        // 3. Akun Dapur
        User::create([
            'name' => 'Staf Dapur',
            'email' => 'dapur@kafe.com',
            'role' => 'dapur',
            'password' => Hash::make('password')
        ]);
    }
}
