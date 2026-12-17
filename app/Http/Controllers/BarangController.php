<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    // Menampilkan daftar barang
    public function index(Request $request)
    {
        $categories = [
            'Semua',
            'Semen',
            'Besi',
            'Cat',
            'Pipa',
            'Keramik',
        ];

        $selectedCategory = $request->query('kategori', 'Semua');
        $search = trim((string) $request->query('search', ''));
        $filter = $request->query('filter');

        $query = Barang::query();

        // Filter kategori
        if ($selectedCategory && $selectedCategory !== 'Semua') {
            $query->where('kategori', $selectedCategory);
        }

        // Pencarian nama, merek, dan ukuran
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama_barang', 'like', "%{$search}%")
                    ->orWhere('merek', 'like', "%{$search}%")
                    ->orWhere('ukuran', 'like', "%{$search}%");
            });
        }

        // Filter stok menipis
        if ($filter === 'low_stock') {
            $query->where('stok', '<=', 12);
        }

        $items = $query->orderBy('id_barang')->get();

        return view('items.index', [
            'items' => $items,
            'categories' => $categories,
            'selectedCategory' => $selectedCategory,
            'search' => $search,
            'filter' => $filter,
        ]);
    }

    // Menampilkan form tambah barang
    public function create()
    {
        $categories = [
            'Semen',
            'Besi',
            'Cat',
            'Pipa',
            'Keramik',
            'Material',
            'Paku',
            'Alat',
        ];

        return view('items.create', [
            'categories' => $categories,
        ]);
    }

    // Menyimpan barang baru
    public function store(Request $request)
    {
        $cleanedPrice = preg_replace(
            '/[^0-9]/',
            '',
            (string) $request->input('harga_jual', '')
        );

        $request->merge([
            'harga_jual' => $cleanedPrice === ''
                ? null
                : (int) $cleanedPrice,

            'stok' => $request->filled('stok')
                ? (int) $request->input('stok')
                : 0,
        ]);

        $validated = $request->validate([
            'nama_barang' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:100'],
            'merek' => ['nullable', 'string', 'max:100'],
            'ukuran' => ['nullable', 'string', 'max:100'],
            'satuan' => ['required', 'string', 'max:50'],
            'harga_jual' => ['required', 'integer', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
        ], [
            'nama_barang.required' => 'Nama barang wajib diisi.',
            'kategori.required' => 'Kategori barang wajib diisi.',
            'satuan.required' => 'Satuan barang wajib diisi.',
            'harga_jual.required' => 'Harga jual wajib diisi.',
            'harga_jual.min' => 'Harga jual tidak boleh kurang dari 0.',
            'stok.min' => 'Stok awal tidak boleh kurang dari 0.',
        ]);

        $barang = Barang::create($validated);

        return redirect()
            ->route('items.index')
            ->with(
                'success_banner',
                "Barang \"{$barang->nama_barang}\" berhasil disimpan ke katalog."
            );
    }

    // Memperbarui data barang
    public function update(Request $request, Barang $barang)
    {
        $cleanedPrice = preg_replace(
            '/[^0-9]/',
            '',
            (string) $request->input('harga_jual', $barang->harga_jual)
        );

        $request->merge([
            'harga_jual' => $cleanedPrice === ''
                ? null
                : (int) $cleanedPrice,
        ]);

        $validated = $request->validate([
            'nama_barang' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:100'],
            'merek' => ['nullable', 'string', 'max:100'],
            'ukuran' => ['nullable', 'string', 'max:100'],
            'satuan' => ['required', 'string', 'max:50'],
            'harga_jual' => ['required', 'integer', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
        ]);

        $barang->update($validated);

        return redirect()
            ->route('items.index')
            ->with(
                'success_banner',
                "Data barang \"{$barang->nama_barang}\" berhasil diperbarui."
            );
    }
}
