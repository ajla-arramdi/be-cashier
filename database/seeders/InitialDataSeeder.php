<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Produk;

class InitialDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin'
        ]);

        // Create cashier user
        User::create([
            'name' => 'Cashier User',
            'email' => 'cashier@example.com',
            'password' => Hash::make('password'),
            'role' => 'kasir'
        ]);

        // Create sample products
        Produk::create([
            'nama' => 'Nasi Goreng',
            'kategori' => 'Makanan',
            'stok' => 50,
            'harga' => 15000
        ]);

        Produk::create([
            'nama' => 'Mie Goreng',
            'kategori' => 'Makanan',
            'stok' => 40,
            'harga' => 12000
        ]);

        Produk::create([
            'nama' => 'Ayam Penyet',
            'kategori' => 'Makanan',
            'stok' => 30,
            'harga' => 20000
        ]);

        Produk::create([
            'nama' => 'Es Teh Manis',
            'kategori' => 'Minuman',
            'stok' => 100,
            'harga' => 5000
        ]);

        Produk::create([
            'nama' => 'Kopi Hitam',
            'kategori' => 'Minuman',
            'stok' => 80,
            'harga' => 7000
        ]);
    }
}
