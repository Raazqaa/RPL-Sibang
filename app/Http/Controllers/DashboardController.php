<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        Carbon::setLocale('id');
        $today = Carbon::now();

        // Data sementara untuk tampilan dashboard
        $salesToday = 4820000;
        $salesGrowthPercent = 12;
        $incomingItemsCount = 38;
        $suppliersCount = 3;
        $activeSkuCount = 1046;
        $categoriesCount = 7;
        $lowStockCount = 9;

        $attentionItems = collect([
            ['name' => 'Semen Tiga Roda 50 kg', 'stock_label' => '8 zak'],
            ['name' => 'Paku 5 cm', 'stock_label' => '3 kg'],
            ['name' => 'Cat Dulux Putih 5 L', 'stock_label' => '2 kaleng'],
            ['name' => 'Pipa PVC ¾"', 'stock_label' => '11 batang'],
        ]);

        // Mengambil data barang dari database jika tabel tersedia
        if (Schema::hasTable('barang')) {
            $totalFromDb = DB::table('barang')->count();

            if ($totalFromDb > 0) {
                $activeSkuCount = $totalFromDb;
            }

            $lowFromDb = DB::table('barang')
                ->where('stok', '<=', 12)
                ->orderBy('stok')
                ->limit(4)
                ->get();

            if ($lowFromDb->isNotEmpty()) {
                $lowStockCount = DB::table('barang')
                    ->where('stok', '<=', 12)
                    ->count();

                $attentionItems = $lowFromDb->map(function ($row) {
                    $satuan = $row->satuan ?? 'unit';

                    return [
                        'name' => $row->nama_barang,
                        'stock_label' => $row->stok . ' ' . $satuan,
                    ];
                });
            }
        }

        // Grafik penjualan 7 hari (data sementara)
        $weeklySales = [
            ['day' => 'Jum', 'value' => 45, 'active' => false],
            ['day' => 'Sab', 'value' => 62, 'active' => false],
            ['day' => 'Min', 'value' => 36, 'active' => false],
            ['day' => 'Sen', 'value' => 70, 'active' => false],
            ['day' => 'Sel', 'value' => 55, 'active' => false],
            ['day' => 'Rab', 'value' => 47, 'active' => false],
            ['day' => 'Kam', 'value' => 88, 'active' => true],
        ];

        return view('dashboard', [
            'formattedDate' => $today->translatedFormat('l, j F Y'),
            'salesTodayLabel' => 'Rp 4,82 jt',
            'salesTodayRaw' => $salesToday,
            'salesGrowthPercent' => $salesGrowthPercent,
            'incomingItemsCount' => $incomingItemsCount,
            'suppliersCount' => $suppliersCount,
            'activeSkuCount' => $activeSkuCount,
            'categoriesCount' => $categoriesCount,
            'lowStockCount' => $lowStockCount,
            'weeklySales' => $weeklySales,
            'attentionItems' => $attentionItems,
        ]);
    }
}
