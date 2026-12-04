
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PrediksiController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PengaturanController;

// Halaman login hanya untuk pengguna yang belum login
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

});

// Semua halaman admin harus login terlebih dahulu
Route::middleware('auth')->group(function () {

    Route::get('/', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::resource('buku', BukuController::class)
    ->only(['index', 'store', 'update', 'destroy']);

    Route::resource('peminjaman', PeminjamanController::class)
    ->only(['index', 'store', 'update', 'destroy']);

    Route::get('/prediksi', [PrediksiController::class, 'index'])
        ->name('prediksi');
    
    Route::get('/prediksi-buku', [\App\Http\Controllers\PrediksiBukuController::class, 'index'])
    ->name('prediksi.buku');

    Route::get('/import', [ImportController::class, 'index'])
        ->name('import');

    Route::post('/import', [ImportController::class, 'upload']);

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::resource('anggota', AnggotaController::class)
        ->only(['index', 'store', 'update', 'destroy']);

    Route::get('/laporan', [LaporanController::class, 'index'])
    ->name('laporan.index');
    Route::get('/laporan/export', [LaporanController::class, 'export'])->name('laporan.export');

    Route::get('/pengaturan', [PengaturanController::class, 'index'])
    ->name('pengaturan.index');

Route::put('/pengaturan', [PengaturanController::class, 'update'])
    ->name('pengaturan.update');

Route::put('/pengaturan/password', [PengaturanController::class, 'updatePassword'])
    ->name('pengaturan.password');
});
