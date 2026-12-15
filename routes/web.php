<?php

use App\Http\Controllers\AuthController; //SSO
use App\Http\Controllers\Dashboard\MainController as MaindashboardController;
use App\Http\Controllers\Dashboard\Daftarbuku\MainController as DaftarbukuMainController;
use App\Http\Controllers\Dashboard\Publikasi\MainController as DaftarkatalogpublikasiMainController;
use App\Http\Controllers\Dashboard\Inventaris\MainController as InventarisDaftarbukuMainController;
use App\Http\Controllers\Dashboard\Peminjamanbuku\MainController as PeminjamanbukuMainController;
use App\Http\Controllers\Dashboard\Pengunjung\MainController as PengunjungMainController;
use App\Http\Controllers\Dashboard\Aplikasi\MainController as AplikasiMainController;
use App\Http\Controllers\Guests\MainController;
use Illuminate\Support\Facades\Route;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


Route::get('/', [MainController::class, 'index'])->name('landing');
Route::post('/', [MainController::class, 'datatabledaftarbuku'])->name('datatabledaftarbuku');
Route::get('/detailbuku/{id}', [MainController::class, 'show'])->name('detailbuku');

// GUEST (hanya yang belum login)
Route::middleware(['check-access'])->group(function () {

    // Route::get('/pengunjung/tambahpengunjung', [MainController::class, 'pengunjung'])->name('pengunjung.tambahpengunjung');
    // Route::post('/pengunjung/tambahpengunjung', [MainController::class, 'postpengunjung'])->name('pengunjung.postpengunjung');
});

// AUTH (semua route dashboard yang lama masuk ke sini)
Route::middleware(['sso'])->group(function () {
    Route::get('/dashboard', [MaindashboardController::class, 'index'])->name('dashboard');

    Route::get('/logout', [AuthController::class, 'logout'])->name('logout'); //LOGOUT SSO

    // daftar buku
    Route::get('/daftarbuku', [DaftarbukuMainController::class, 'index'])->name('daftarbuku');
    Route::post('/daftarbuku/datatabledaftarbuku', [DaftarbukuMainController::class, 'datatabledaftarbuku'])->name('daftarbuku.datatabledaftarbuku');
    Route::get('/daftarbuku/tambahbuku', [DaftarbukuMainController::class, 'tambah'])->name('daftarbuku.tambah');
    Route::post('/daftarbuku/tambahbuku', [DaftarbukuMainController::class, 'create'])->name('daftarbuku.create');
    Route::post('/daftarbuku/tambahkategoribuku', [DaftarbukuMainController::class, 'createkategoribuku'])->name('kategoribuku.createkategoribuku');
    Route::post('/daftarbuku/tambahpenulisbuku', [DaftarbukuMainController::class, 'createpenulisbuku'])->name('penulisbuku.createpenulisbuku');
    Route::post('/daftarbuku/tambahpenerbitbuku', [DaftarbukuMainController::class, 'createpenerbitbuku'])->name('penerbitbuku.createpenerbitbuku');
    Route::post('/daftarbuku/tambahorderbuku', [DaftarbukuMainController::class, 'createorderbuku'])->name('orderbuku.createorderbuku');
    Route::get('/daftarbuku/edit/{id}', [DaftarbukuMaincontroller::class, 'edit'])->name('daftarbuku.edit');
    Route::put('/daftarbuku/update/{id}', [DaftarbukuMaincontroller::class, 'update'])->name('daftarbuku.update');
    Route::post('/daftarbuku/hapusbuku', [DaftarbukuMainController::class, 'destroy'])->name('daftarbuku.destroy');

    // daftar katalog publikasi
    Route::get('/daftarkatalogpublikasi', [DaftarkatalogpublikasiMainController::class, 'index'])->name('daftarkatalogpublikasi');
    Route::post('/daftarkatalogpublikasi/datatabledaftarkatalogpublikasi', [DaftarkatalogpublikasiMainController::class, 'datatabledaftarkatalogpublikasi'])->name('daftarkatalogpublikasi.datatabledaftarkatalogpublikasi');
    Route::get('/daftarkatalogpublikasi/tambahkatalogpublikasi', [DaftarkatalogpublikasiMainController::class, 'tambah'])->name('daftarkatalogpublikasi.tambah');
    Route::post('/daftarkatalogpublikasi/tambahkatalogpublikasi', [DaftarkatalogpublikasiMainController::class, 'create'])->name('daftarkatalogpublikasi.create');
    Route::get('/daftarkatalogpublikasi/edit/{id}', [DaftarkatalogpublikasiMaincontroller::class, 'edit'])->name('daftarkatalogpublikasi.edit');
    Route::put('/daftarkatalogpublikasi/update/{id}', [DaftarkatalogpublikasiMaincontroller::class, 'update'])->name('daftarkatalogpublikasi.update');

    // inventaris
    // daftar buku
    Route::get('/inventaris/daftarbuku', [InventarisDaftarbukuMainController::class, 'index'])->name('inventaris.daftarbuku');
    Route::post('/inventaris/datatabledaftarbuku', [InventarisDaftarbukuMainController::class, 'datatabledaftarbuku'])->name('inventaris.datatabledaftarbuku');
    Route::post('/inventaris/destroy', [InventarisDaftarbukuMainController::class, 'destroy'])->name('inventaris.destroy');
    Route::post('/inventaris/cetak', [InventarisDaftarbukuMainController::class, 'cetak'])->name('inventaris.cetak');

    // sirkulasi
    // peminjaman buku
    Route::get('/peminjamanbuku', [PeminjamanbukuMainController::class, 'index'])->name('peminjamanbuku');
    Route::post('/peminjamanbuku/datatablepeminjamanbuku', [PeminjamanbukuMainController::class, 'datatablepeminjamanbuku'])->name('peminjamanbuku.datatablepeminjamanbuku');
    Route::get('/peminjamanbuku/tambahpeminjamanbuku', [PeminjamanbukuMainController::class, 'tambah'])->name('peminjamanbuku.tambahpeminjamanbuku');
    Route::post('/peminjamanbuku/tambahpeminjamanbuku', [PeminjamanbukuMainController::class, 'create'])->name('peminjamanbuku.create');
    Route::post('/peminjamanbuku/detail', [PeminjamanbukuMainController::class, 'detail'])->name('peminjamanbuku.detail');
    Route::post('/peminjamanbuku/cancel', [PeminjamanbukuMainController::class, 'cancel'])->name('peminjamanbuku.cancel');
    Route::post('/peminjamanbuku/return', [PeminjamanbukuMainController::class, 'return'])->name('peminjamanbuku.return');

    // pengunjung
    Route::get('/pengunjung', [PengunjungMainController::class, 'index'])->name('pengunjung');
    Route::post('/pengunjung/datatablepengunjung', [PengunjungMainController::class, 'datatablepengunjung'])->name('pengunjung.datatablepengunjung');
    Route::post('/pengunjung/scan', [PengunjungMainController::class, 'scan'])->name('pengunjung.scan');

    // aplikasi
    Route::get('/aplikasi', [AplikasiMainController::class, 'index'])->name('aplikasi');
    Route::put('/aplikasi/update', [AplikasiMaincontroller::class, 'update'])->name('aplikasi.update');
});
