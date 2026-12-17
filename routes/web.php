
<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\BarangMasukController;
use App\Http\Controllers\LaporanController;


Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

// Login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');
});

// Halaman yang membutuhkan login
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/data-barang', [BarangController::class, 'index'])
        ->name('items.index');

    Route::get('/data-barang/tambah', [BarangController::class, 'create'])
        ->name('items.create');

    Route::post('/data-barang', [BarangController::class, 'store'])
        ->name('items.store');

    Route::put('/data-barang/{barang}', [BarangController::class, 'update'])
        ->name('items.update');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
    // Transaksi Penjualan

    Route::get('/penjualan', [PenjualanController::class, 'index'])
        ->name('sales.index');
    Route::post('/penjualan', [PenjualanController::class, 'store'])
        ->name('sales.store');


    Route::get('/barang-masuk', [BarangMasukController::class, 'index'])->name('stock-in.index');
    Route::post('/barang-masuk', [BarangMasukController::class, 'store'])->name('stock-in.store');



    Route::get('/laporan', [LaporanController::class, 'index'])->name('reports.index');
    Route::get('/laporan/cetak', [LaporanController::class, 'print'])->name('reports.print');
});
