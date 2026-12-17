<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PenjualanTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_process_sale_and_decrement_stock(): void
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

        $response = $this->actingAs($user)->post('/penjualan', [
            'items' => [
                ['id_barang' => $semen->id_barang, 'jumlah' => 2],
            ],
        ]);

        $response->assertRedirect('/penjualan');
        $response->assertSessionHas('success_banner');

        $this->assertDatabaseHas('barang', [
            'id_barang' => $semen->id_barang,
            'stok' => 6,
        ]);

        $this->assertDatabaseHas('transaksi', [
            'jenis_transaksi' => 'penjualan',
            'total' => 136000,
        ]);
    }

    public function test_rejects_sale_when_quantity_exceeds_available_stock(): void
    {
        $user = User::factory()->create([
            'username' => 'nurjaman',
            'role' => 'owner',
        ]);

        $cat = Barang::create([
            'nama_barang' => 'Cat Dulux Putih 5 L',
            'kategori' => 'Cat',
            'merek' => 'Dulux',
            'ukuran' => '5 Liter',
            'satuan' => 'kaleng',
            'harga_jual' => 185000,
            'stok' => 2,
        ]);

        $response = $this->actingAs($user)->from('/penjualan')->post('/penjualan', [
            'items' => [
                ['id_barang' => $cat->id_barang, 'jumlah' => 3],
            ],
        ]);

        $response->assertRedirect('/penjualan');
        $response->assertSessionHasErrors('stock');
        $this->assertDatabaseHas('barang', [
            'id_barang' => $cat->id_barang,
            'stok' => 2,
        ]);
        $this->assertDatabaseCount('transaksi', 0);
    }
}
