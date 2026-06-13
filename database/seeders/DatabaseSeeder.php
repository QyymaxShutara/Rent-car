<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed admin / default users
        User::updateOrCreate(
            ['email' => 'admin@DriveGo.com'],
            [
                'name' => 'Admin DriveGo',
                'password' => bcrypt('admin123'),
            ]
        );

        // 2. Seed Inventaris Barang
        \App\Models\inventarisbarang::truncate();
        \App\Models\inventarisbarang::create([
            'jenis Iphone' => 'iPhone 15 Pro Max 256GB Titanium',
            'ketersediaan' => 'Tersedia',
            'kondisi barang' => 'Mulus 99% Like New',
        ]);
        \App\Models\inventarisbarang::create([
            'jenis Iphone' => 'iPhone 15 Pro 128GB Blue Titanium',
            'ketersediaan' => 'Disewa',
            'kondisi barang' => 'Mulus 98% Screen Protector On',
        ]);
        \App\Models\inventarisbarang::create([
            'jenis Iphone' => 'iPhone 14 Pro 256GB Space Black',
            'ketersediaan' => 'Tersedia',
            'kondisi barang' => 'Mulus 97% Fullset',
        ]);
        \App\Models\inventarisbarang::create([
            'jenis Iphone' => 'iPhone 13 Pro 128GB Sierra Blue',
            'ketersediaan' => 'Tersedia',
            'kondisi barang' => 'Mulus 96% BH 88%',
        ]);

        // 3. Seed Pelanggan
        \App\Models\pelanggan::truncate();
        \App\Models\pelanggan::create([
            'nama' => 'Budi Santoso',
            'email' => 'pelanggan@DriveGo.com',
            'password' => 'pelanggan123', // Demo login password
            'KTP' => '3273012345678901',
            'alamat' => 'Jl. Kebon Jeruk No. 12, Jakarta Barat',
            'nomor telepon' => '081234567890',
            'time' => now(),
        ]);
        \App\Models\pelanggan::create([
            'nama' => 'Ani Wijaya',
            'email' => 'ani@DriveGo.com',
            'password' => bcrypt('ani12345'),
            'KTP' => '3273019876543210',
            'alamat' => 'Jl. Sudirman No. 45, Jakarta Pusat',
            'nomor telepon' => '085678901234',
            'time' => now(),
        ]);

        // 4. Seed Transaksi Penyewaan
        \App\Models\transaksipenyewaan::truncate();
        \App\Models\transaksipenyewaan::create([
            'penyewa' => 'Budi Santoso',
            'tanggal sewa' => '2026-05-25',
            'durasi sewa' => '7 Hari',
            'pembayaran' => 'lunas',
        ]);
        \App\Models\transaksipenyewaan::create([
            'penyewa' => 'Ani Wijaya',
            'tanggal sewa' => '2026-06-01',
            'durasi sewa' => '3 Hari',
            'pembayaran' => 'belum lunas',
        ]);
    }
}
