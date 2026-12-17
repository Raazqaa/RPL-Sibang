<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BarangMasukTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_record_stock_in_and_increment_item_stock(): void
    {
        $user = User::factory()->create([
            'username' => 'nurjaman',
            'role' => 'owner',
        ]);

        $semen = Barang::create([
            'nama_barang' => 'Semen Tiga Roda 50 kg',
            'kategori' => 'Semen',
            'merek' => 'Tiga Roda',
            'ukuran' => '50 kg per zak',
            'satuan' => 'zak',
            'harga_jual' => 68000,
            'stok' => 8,
        ]);

        $response = $this->actingAs($user)->post('/barang-masuk', [
            'id_barang' => $semen->id_barang,
            'jumlah' => 40,
            'tanggal' => '2026-12-03',
            'supplier' => 'UD Sumber Makmur',
        ]);

        $response->assertRedirect('/barang-masuk');
        $response->assertSessionHas('success_banner');

        $this->assertDatabaseHas('barang', [
            'id_barang' => $semen->id_barang,
            'stok' => 48,
        ]);

        $this->assertDatabaseHas('transaksi', [
            'jenis_transaksi' => 'barang_masuk',
            'supplier' => 'UD Sumber Makmur',
        ]);
    }
}
