<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DetailPesananController;
use App\Http\Controllers\Admin\JenisLayananController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\LayananController;
use App\Http\Controllers\Admin\PenggunaController;
use App\Http\Controllers\Admin\PesananController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\PdfController;
use App\Http\Controllers\Pelanggan\PesananController as PelangganPesananController;
use App\Http\Controllers\Publik\CekPesananController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API backend NAT Laundry.
|--------------------------------------------------------------------------
*/

// ---------- Publik ----------
Route::get('/layanan', [LayananController::class, 'index']);
Route::get('/layanan/{layanan}', [LayananController::class, 'show']);
Route::get('/jenis-layanan', [JenisLayananController::class, 'index']);

// cek pesanan, riwayat, dan PDF lewat kode (tanpa login)
Route::middleware('throttle:60,1')->group(function () {
    Route::get('/pesanan/kode/{kode}', [CekPesananController::class, 'show']);
    Route::get('/pesanan/kode/{kode}/riwayat', [CekPesananController::class, 'riwayat']);
    Route::get('/pesanan/kode/{kode}/export-pdf', [PdfController::class, 'pesanan']);
    Route::get('/pesanan/kode/{kode}/riwayat/export-pdf', [PdfController::class, 'riwayat']);
});

// ---------- Auth ----------
Route::prefix('auth')->group(function () {
    Route::middleware('throttle:10,1')->group(function () {
        Route::post('/login', [AuthController::class, 'login']);
        Route::post('/register', [AuthController::class, 'register']);
    });

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);
    });
});

// ---------- Pelanggan (login) ----------
Route::middleware(['auth:sanctum', 'role:pelanggan'])
    ->prefix('pelanggan')
    ->group(function () {
        Route::get('/pesanan', [PelangganPesananController::class, 'index']);
        Route::get('/pesanan/{id}', [PelangganPesananController::class, 'show']);
        Route::get('/riwayat', [PelangganPesananController::class, 'riwayat']);
    });

// ---------- Admin ----------
Route::middleware(['auth:sanctum', 'role:admin'])
    ->prefix('admin')
    ->group(function () {
        Route::apiResources([
            'pengguna' => PenggunaController::class,
            'jenis-layanan' => JenisLayananController::class,
            'layanan' => LayananController::class,
            'pesanan' => PesananController::class,
            'detail-pesanan' => DetailPesananController::class,
        ], [
            'parameters' => [
                'jenis-layanan' => 'jenisLayanan',
                'detail-pesanan' => 'detailPesanan',
            ],
        ]);

        Route::controller(DashboardController::class)->prefix('dashboard')->group(function () {
            Route::get('/', 'index');
            Route::get('/grafik-penjualan', 'grafikPenjualan');
            Route::get('/pesanan-diproses', 'pesananDiproses');
            Route::get('/grafik-pelanggan-baru', 'grafikPelangganBaru');
            Route::get('/grafik-pelanggan', 'grafikPelangganBaru'); // alias
        });

        Route::get('/laporan', [LaporanController::class, 'index']);
        Route::get('/laporan/semua', [LaporanController::class, 'semua']);
        Route::get('/laporan/export-pdf', [PdfController::class, 'laporan']);
    });
