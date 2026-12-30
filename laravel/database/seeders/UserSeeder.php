<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Pembeli;
use App\Models\Penjual;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Membuat akun demo wajib dan beberapa akun tambahan untuk pengujian F2.
     */
    public function run(): void
    {
        $password = Hash::make('password');

        // 1. Akun Demo Admin (wajib PRD)
        $adminDemo = User::updateOrCreate(
            ['email' => 'admin@demo.test'],
            [
                'name' => 'Admin Utama',
                'password' => $password,
                'role' => 'admin',
                'status' => 'aktif',
            ]
        );
        Admin::updateOrCreate(
            ['user_id' => $adminDemo->id],
            ['jabatan' => 'Super Admin']
        );

        // Admin tambahan untuk uji edit jabatan & proteksi hapus user lain
        $adminModerator = User::updateOrCreate(
            ['email' => 'moderator@demo.test'],
            [
                'name' => 'Nasya Alya (Admin)',
                'password' => $password,
                'role' => 'admin',
                'status' => 'aktif',
            ]
        );
        Admin::updateOrCreate(
            ['user_id' => $adminModerator->id],
            ['jabatan' => 'Moderator Katalog']
        );

        // 2. Akun Demo Penjual (wajib PRD)
        $penjualDemo = User::updateOrCreate(
            ['email' => 'penjual@demo.test'],
            [
                'name' => 'Budi Santoso',
                'password' => $password,
                'role' => 'penjual',
                'status' => 'aktif',
            ]
        );
        Penjual::updateOrCreate(
            ['id_user' => $penjualDemo->id],
            [
                'nama_toko' => 'Cho & Co Official',
                'deskripsi_toko' => 'Koleksi fashion kasual dan streetwear lokal berkualitas.',
            ]
        );

        $penjual2 = User::updateOrCreate(
            ['email' => 'butik@demo.test'],
            [
                'name' => 'Siti Rahma',
                'password' => $password,
                'role' => 'penjual',
                'status' => 'aktif',
            ]
        );
        Penjual::updateOrCreate(
            ['id_user' => $penjual2->id],
            [
                'nama_toko' => 'Nusantara Apparel',
                'deskripsi_toko' => 'Pakaian formal, kemeja linen, dan jaket harian.',
            ]
        );

        // 3. Akun Demo Pembeli (wajib PRD)
        $pembeliDemo = User::updateOrCreate(
            ['email' => 'pembeli@demo.test'],
            [
                'name' => 'Rina Kartika',
                'password' => $password,
                'role' => 'pembeli',
                'status' => 'aktif',
            ]
        );
        Pembeli::updateOrCreate(
            ['id_user' => $pembeliDemo->id],
            [
                'alamat_pengiriman' => 'Jl. Telekomunikasi No. 1, Bandung',
            ]
        );

        // Tambahan data pembeli untuk filter status & pagination di Kelola User
        $extraPembelis = [
            ['name' => 'Andi Pratama', 'email' => 'andi@demo.test', 'status' => 'aktif', 'alamat' => 'Jl. Dago No. 45, Bandung'],
            ['name' => 'Dewi Lestari', 'email' => 'dewi@demo.test', 'status' => 'aktif', 'alamat' => 'Jl. Sudirman No. 12, Jakarta'],
            ['name' => 'Fajar Nugroho', 'email' => 'fajar@demo.test', 'status' => 'nonaktif', 'alamat' => 'Jl. Malioboro No. 88, Yogyakarta'],
            ['name' => 'Maya Putri', 'email' => 'maya@demo.test', 'status' => 'aktif', 'alamat' => 'Jl. Diponegoro No. 19, Surabaya'],
            ['name' => 'Rizky Ramadhan', 'email' => 'rizky@demo.test', 'status' => 'nonaktif', 'alamat' => 'Jl. Merdeka No. 7, Semarang'],
            ['name' => 'Tara Amelia', 'email' => 'tara@demo.test', 'status' => 'aktif', 'alamat' => 'Jl. Asia Afrika No. 30, Bandung'],
            ['name' => 'Gilang Saputra', 'email' => 'gilang@demo.test', 'status' => 'aktif', 'alamat' => 'Jl. Ahmad Yani No. 15, Malang'],
        ];

        foreach ($extraPembelis as $item) {
            $user = User::updateOrCreate(
                ['email' => $item['email']],
                [
                    'name' => $item['name'],
                    'password' => $password,
                    'role' => 'pembeli',
                    'status' => $item['status'],
                ]
            );
            Pembeli::updateOrCreate(
                ['id_user' => $user->id],
                ['alamat_pengiriman' => $item['alamat']]
            );
        }
    }
}
