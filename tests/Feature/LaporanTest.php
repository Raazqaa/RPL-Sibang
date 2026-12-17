<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\DetailTransaksi;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LaporanTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_view_report_and_filter_by_period(): void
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
            'stok' => 10,
        ]);

        $trx = Transaksi::create([
            'user_id' => $user->id,
            'tanggal' => '2026-12-10',
            'jenis_transaksi' => 'penjualan',
            'total' => 136000,
        ]);

        DetailTransaksi::create([
            'id_transaksi' => $trx->id_transaksi,
            'id_barang' => $semen->id_barang,
            'jumlah' => 2,
            'harga' => 68000,
            'subtotal' => 136000,
        ]);

        $response = $this->actingAs($user)->get('/laporan?start_date=2026-12-01&end_date=2026-12-31');

        $response->assertStatus(200);
        $response->assertSee('Semen Tiga Roda 50 kg');
        $response->assertSee('Keluar');
    }
}
