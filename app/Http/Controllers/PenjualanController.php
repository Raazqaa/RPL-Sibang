<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\DetailTransaksi;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PenjualanController extends Controller
{
    public function index()
    {
        $items = Barang::orderBy('id_barang')->get();

        $catalogJs = [];
        foreach ($items as $item) {
            $catalogJs[$item->id_barang] = [
                'id' => $item->id_barang,
                'name' => $item->nama_barang,
                'price' => (int) $item->harga_jual,
                'stock' => (int) $item->stok,
                'unit' => $item->satuan,
            ];
        }

        return view('sales.index', compact('items', 'catalogJs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.id_barang' => ['required', 'integer', 'exists:barang,id_barang'],
            'items.*.jumlah' => ['required', 'integer', 'min:1'],
        ], [
            'items.required' => 'Pilih minimal satu barang ke dalam keranjang.',
            'items.min' => 'Pilih minimal satu barang ke dalam keranjang.',
            'items.*.jumlah.min' => 'Jumlah barang minimal 1.',
        ]);

        try {
            DB::transaction(function () use ($validated, $request) {
                $aggregated = [];

                foreach ($validated['items'] as $entry) {
                    $id = (int) $entry['id_barang'];
                    $qty = (int) $entry['jumlah'];
                    $aggregated[$id] = ($aggregated[$id] ?? 0) + $qty;
                }

                $total = 0;
                $detailRows = [];

                foreach ($aggregated as $idBarang => $jumlahDiminta) {
                    $barang = Barang::where('id_barang', $idBarang)->lockForUpdate()->first();

                    if (! $barang || $jumlahDiminta > $barang->stok) {
                        $sisaStok = $barang ? $barang->stok : 0;
                        $satuan = $barang ? $barang->satuan : 'unit';
                        $namaBarang = $barang ? $barang->nama_barang : 'Barang';

                        throw ValidationException::withMessages([
                            'stock' => "Stok tidak cukup. {$namaBarang} hanya tersisa {$sisaStok} {$satuan}, ubah jumlahnya.",
                        ]);
                    }

                    $harga = (int) $barang->harga_jual;
                    $subtotal = $harga * $jumlahDiminta;
                    $total += $subtotal;

                    $detailRows[] = [
                        'barang' => $barang,
                        'jumlah' => $jumlahDiminta,
                        'harga' => $harga,
                        'subtotal' => $subtotal,
                    ];
                }

                $transaksi = Transaksi::create([
                    'user_id' => $request->user()?->id,
                    'tanggal' => now()->toDateString(),
                    'jenis_transaksi' => 'penjualan',
                    'total' => $total,
                ]);

                foreach ($detailRows as $row) {
                    DetailTransaksi::create([
                        'id_transaksi' => $transaksi->id_transaksi,
                        'id_barang' => $row['barang']->id_barang,
                        'jumlah' => $row['jumlah'],
                        'harga' => $row['harga'],
                        'subtotal' => $row['subtotal'],
                    ]);

                    $row['barang']->decrement('stok', $row['jumlah']);
                }
            });
        } catch (ValidationException $e) {
            return back()
                ->withInput()
                ->withErrors($e->errors());
        }

        return redirect()
            ->route('sales.index')
            ->with('success_banner', 'Transaksi berhasil disimpan. Stok barang diperbarui otomatis.');
    }
}
