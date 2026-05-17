<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Kategori;
use App\Models\Obat;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Users
        User::create([
            'name' => 'Admin Apotek',
            'email' => 'admin@apotek.com',
            'password' => Hash::make('password'),
            'role' => 'admin'
        ]);

        User::create([
            'name' => 'Kasir Apotek',
            'email' => 'kasir@apotek.com',
            'password' => Hash::make('password'),
            'role' => 'kasir'
        ]);

        // Kategoris
        $kategoris = [
            ['nama_kategori' => 'Analgesik', 'deskripsi' => 'Obat pereda nyeri'],
            ['nama_kategori' => 'Antibiotik', 'deskripsi' => 'Obat pembasmi bakteri'],
            ['nama_kategori' => 'Vitamin', 'deskripsi' => 'Suplemen vitamin'],
            ['nama_kategori' => 'Antiseptik', 'deskripsi' => 'Obat pembersih luka'],
            ['nama_kategori' => 'Antasida', 'deskripsi' => 'Obat maag dan lambung'],
        ];

        foreach ($kategoris as $kategori) {
            Kategori::create($kategori);
        }

        // Obats
        $obats = [
            [
                'kode_obat' => 'OBT001',
                'nama_obat' => 'Paracetamol 500mg',
                'kategori_id' => 1,
                'harga_beli' => 5000,
                'harga_jual' => 8000,
                'stok' => 100,
                'stok_minimum' => 10,
                'expired_date' => '2025-12-31',
                'satuan' => 'tablet',
                'keterangan' => 'Obat pereda demam dan nyeri'
            ],
            [
                'kode_obat' => 'OBT002',
                'nama_obat' => 'Amoxicillin 500mg',
                'kategori_id' => 2,
                'harga_beli' => 12000,
                'harga_jual' => 15000,
                'stok' => 50,
                'stok_minimum' => 5,
                'expired_date' => '2025-06-30',
                'satuan' => 'kapsul',
                'keterangan' => 'Antibiotik spektrum luas'
            ],
            [
                'kode_obat' => 'OBT003',
                'nama_obat' => 'Vitamin C 1000mg',
                'kategori_id' => 3,
                'harga_beli' => 15000,
                'harga_jual' => 20000,
                'stok' => 80,
                'stok_minimum' => 15,
                'expired_date' => '2025-03-31',
                'satuan' => 'tablet',
                'keterangan' => 'Suplemen vitamin C dosis tinggi'
            ],
            [
                'kode_obat' => 'OBT004',
                'nama_obat' => 'Povidone Iodine',
                'kategori_id' => 4,
                'harga_beli' => 25000,
                'harga_jual' => 35000,
                'stok' => 30,
                'stok_minimum' => 5,
                'expired_date' => '2025-08-31',
                'satuan' => 'botol',
                'keterangan' => 'Antiseptik untuk luka'
            ],
            [
                'kode_obat' => 'OBT005',
                'nama_obat' => 'Antasida DO I',
                'kategori_id' => 5,
                'harga_beli' => 8000,
                'harga_jual' => 12000,
                'stok' => 5,
                'stok_minimum' => 10,
                'expired_date' => '2025-05-31',
                'satuan' => 'tablet',
                'keterangan' => 'Obat maag dan lambung'
            ],
        ];

        foreach ($obats as $obat) {
            Obat::create($obat);
        }
    }
}