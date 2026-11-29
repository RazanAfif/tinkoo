<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Customer;
use App\Models\Kategori;
use App\Models\Manager;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin
        $userAdmin = User::create([
            'nama' => 'Admin Tinkoo',
            'email' => 'admin@tinkoo.test',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);
        Admin::create([
            'id_user' => $userAdmin->id_user,
            'jabatan' => 'Staff Operasional & Gudang',
        ]);

        // 2. Akun Manager
        $userManager = User::create([
            'nama' => 'Manager Tinkoo',
            'email' => 'manager@tinkoo.test',
            'password' => Hash::make('password123'),
            'role' => 'manager',
        ]);
        Manager::create([
            'id_user' => $userManager->id_user,
            'jabatan' => 'Kepala Operasional',
        ]);

        // 3. Akun Customer
        $userCustomer = User::create([
            'nama' => 'Budi Santoso',
            'email' => 'customer@tinkoo.test',
            'password' => Hash::make('password123'),
            'role' => 'customer',
        ]);
        Customer::create([
            'id_user' => $userCustomer->id_user,
            'no_hp' => '081234567890',
            'alamat' => 'Jl. RS. Fatmawati Raya, Pondok Labu, Jakarta Selatan',
        ]);

        // 4. Contoh Kategori & Produk
        $kategori = Kategori::create([
            'id_admin' => $userAdmin->id_user,
            'nama_kategori' => 'Produk Utama',
        ]);

        Produk::create([
            'id_kategori' => $kategori->id_kategori,
            'id_admin' => $userAdmin->id_user,
            'kode_produk' => 'TNK-001',
            'nama_produk' => 'Paket Starter Tinkoo',
            'harga' => 75000.00,
            'stok' => 50,
            'stok_minimum' => 10,
            'deskripsi' => 'Produk contoh awal untuk pengujian katalog dan transaksi.',
        ]);
    }
}