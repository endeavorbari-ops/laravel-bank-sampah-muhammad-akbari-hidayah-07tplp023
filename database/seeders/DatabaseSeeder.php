<?php

namespace Database\Seeders;

use App\Models\DetailSetoran;
use App\Models\JenisSampah;
use App\Models\Setoran;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Login Demo untuk 3 Role (Password semua: password)
        User::create([
            'name' => 'Admin Bank Sampah',
            'email' => 'admin@banksampah.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'no_hp' => '081234567890',
            'alamat' => 'Kantor Pusat Bank Sampah',
            'saldo' => 0,
        ]);

        $petugas = User::create([
            'name' => 'Petugas Lapangan',
            'email' => 'petugas@banksampah.test',
            'password' => Hash::make('password'),
            'role' => 'petugas',
            'no_hp' => '081298765432',
            'alamat' => 'Pos Penimbangan RW 05',
            'saldo' => 0,
        ]);

        $nasabah = User::create([
            'name' => 'Muhammad Akbari Hidayah',
            'email' => 'nasabah@banksampah.test',
            'password' => Hash::make('password'),
            'role' => 'nasabah',
            'no_hp' => '085711223344',
            'alamat' => 'Pamulang, Tangerang Selatan',
            'saldo' => 35000,
        ]);

        // 2. Data Master Jenis Sampah
        $plastik = JenisSampah::create([
            'kode_sampah' => 'SMP-001',
            'nama_sampah' => 'Botol Plastik PET Bening',
            'kategori' => 'Plastik',
            'harga_per_kg' => 4500,
            'satuan' => 'kg',
        ]);

        $kardus = JenisSampah::create([
            'kode_sampah' => 'SMP-002',
            'nama_sampah' => 'Kardus Bekas Kering',
            'kategori' => 'Kertas',
            'harga_per_kg' => 2500,
            'satuan' => 'kg',
        ]);

        JenisSampah::insert([
            [
                'kode_sampah' => 'SMP-003',
                'nama_sampah' => 'Kaleng Aluminium Minuman',
                'kategori' => 'Logam',
                'harga_per_kg' => 14000,
                'satuan' => 'kg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_sampah' => 'SMP-004',
                'nama_sampah' => 'Kertas HVS / Buku Bekas',
                'kategori' => 'Kertas',
                'harga_per_kg' => 3000,
                'satuan' => 'kg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_sampah' => 'SMP-005',
                'nama_sampah' => 'Besi Tua Campur',
                'kategori' => 'Logam',
                'harga_per_kg' => 5500,
                'satuan' => 'kg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // 3. Contoh Transaksi Setoran Awal (Rp 35.000 sesuai saldo nasabah)
        $setoran = Setoran::create([
            'kode_transaksi' => 'STR-20261204-001',
            'nasabah_id' => $nasabah->id,
            'petugas_id' => $petugas->id,
            'tanggal_setor' => now()->toDateString(),
            'total_berat' => 10.00,
            'total_harga' => 35000,
            'catatan' => 'Setoran awal botol plastik dan kardus bersih',
        ]);

        DetailSetoran::create([
            'setoran_id' => $setoran->id,
            'jenis_sampah_id' => $plastik->id,
            'berat' => 5.00,
            'harga_satuan' => 4500,
            'subtotal' => 22500,
        ]);

        DetailSetoran::create([
            'setoran_id' => $setoran->id,
            'jenis_sampah_id' => $kardus->id,
            'berat' => 5.00,
            'harga_satuan' => 2500,
            'subtotal' => 12500,
        ]);
    }
}