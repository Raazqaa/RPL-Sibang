<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\DetailTransaksi;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BarangMasukController extends Controller
{
    public function index()
    {
        $items = Barang::orderBy('nama_barang')->get();

        $riwayatMasuk = Transaksi::with(['details.barang'])
            ->where('jenis_transaksi', 'barang_masuk')
            ->orderByDesc('tanggal')
            ->orderByDesc('id_transaksi')
            ->get();

        return view('stock-in.index', compact('items', 'riwayatMasuk'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_barang' => ['required', 'integer', 'exists:barang,id_barang'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'tanggal' => ['required', 'date'],
            'supplier' => ['required', 'string', 'max:150'],
        ], [
            'id_barang.required' => 'Pilih barang terlebih dahulu.',
            'id_barang.exists' => 'Barang yang dipilih tidak ditemukan.',
            'jumlah.required' => 'Jumlah barang masuk wajib diisi.',
            'jumlah.min' => 'Jumlah barang masuk minimal 1.',
            'tanggal.required' => 'Tanggal penerimaan wajib diisi.',
            'supplier.required' => 'Nama supplier wajib diisi.',
        ]);

        $barangNama = '';
        $satuan = '';
        $jumlahMasuk = (int) $validated['jumlah'];

        DB::transaction(function () use ($validated, $request, $jumlahMasuk, &$barangNama, &$satuan) {
            $barang = Barang::where('id_barang', (int) $validated['id_barang'])
                ->lockForUpdate()
                ->firstOrFail();

            $barangNama = $barang->nama_barang;
            $satuan = $barang->satuan;
            $hargaSatuan = (int) $barang->harga_jual;
            $subtotal = $hargaSatuan * $jumlahMasuk;

            $transaksi = Transaksi::create([
                'user_id' => $request->user()?->id,
                'tanggal' => $validated['tanggal'],
                'jenis_transaksi' => 'barang_masuk',
                'supplier' => trim($validated['supplier']),
                'total' => $subtotal,
            ]);

            DetailTransaksi::create([
                'id_transaksi' => $transaksi->id_transaksi,
                'id_barang' => $barang->id_barang,
                'jumlah' => $jumlahMasuk,
                'harga' => $hargaSatuan,
                'subtotal' => $subtotal,
            ]);

            $barang->increment('stok', $jumlahMasuk);
        });

        return redirect()
            ->route('stock-in.index')
            ->with('success_banner', "Barang masuk dicatat. Stok {$barangNama} bertambah {$jumlahMasuk} {$satuan}.");
    }
}