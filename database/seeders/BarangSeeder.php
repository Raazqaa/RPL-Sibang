<?php

namespace Database\Seeders;

use App\Models\Barang;
use Illuminate\Database\Seeder;

class BarangSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'nama_barang' => 'Semen Tiga Roda 50 kg',
                'kategori' => 'Semen',
                'merek' => 'Tiga Roda',
                'ukuran' => '50 kg per zak',
                'satuan' => 'zak',
                'harga_jual' => 68000,
                'stok' => 8,
            ],
            [
                'nama_barang' => 'Besi Beton 8 mm',
                'kategori' => 'Besi',
                'merek' => 'Krakatau',
                'ukuran' => '8 mm x 12 m',
                'satuan' => 'batang',
                'harga_jual' => 52000,
                'stok' => 140,
            ],
            [
                'nama_barang' => 'Cat Dulux Putih 5 L',
                'kategori' => 'Cat',
                'merek' => 'Dulux',
                'ukuran' => '5 Liter',
                'satuan' => 'kaleng',
                'harga_jual' => 185000,
                'stok' => 2,
            ],
            [
                'nama_barang' => 'Pipa PVC ¾"',
                'kategori' => 'Pipa',
                'merek' => 'Rucika',
                'ukuran' => '¾ inch',
                'satuan' => 'batang',
                'harga_jual' => 24000,
                'stok' => 11,
            ],
            [
                'nama_barang' => 'Paku 5 cm',
                'kategori' => 'Paku',
                'merek' => 'Lokal',
                'ukuran' => '5 cm',
                'satuan' => 'kg',
                'harga_jual' => 19000,
                'stok' => 3,
            ],
            [
                'nama_barang' => 'Keramik 40×40 Putih',
                'kategori' => 'Keramik',
                'merek' => 'Roman',
                'ukuran' => '40x40 cm',
                'satuan' => 'dus',
                'harga_jual' => 72000,
                'stok' => 60,
            ],
            [
                'nama_barang' => 'Pasir Cor',
                'kategori' => 'Material',
                'merek' => 'Lokal',
                'ukuran' => '1 rit',
                'satuan' => 'rit',
                'harga_jual' => 320000,
                'stok' => 12,
            ],
            [
                'nama_barang' => 'Kuas Cat 3"',
                'kategori' => 'Alat',
                'merek' => 'Kenmaster',
                'ukuran' => '3 inch',
                'satuan' => 'pcs',
                'harga_jual' => 12000,
                'stok' => 45,
            ],
        ];

        foreach ($items as $item) {
            Barang::updateOrCreate(
                ['nama_barang' => $item['nama_barang']],
                $item
            );
        }
    }
}
