<?php

use App\Http\Controllers\AuthController; //SSO
use App\Http\Controllers\Dashboard\MainController as MaindashboardController;
use App\Http\Controllers\Dashboard\Daftarbuku\MainController as DaftarbukuMainController;
use App\Http\Controllers\Dashboard\Inventaris\MainController as InventarisDaftarbukuMainController;
use App\Http\Controllers\Dashboard\pengguna\PenggunaController;
use App\Http\Controllers\Dashboard\pengguna\TambahdatapenggunaController;
use App\Http\Controllers\Dashboard\Role\RoleController;
use App\Http\Controllers\Dashboard\Role\TambahdataroleController;
use App\Http\Controllers\Dashboard\Peminjamanbuku\EditpeminjamanbukuController;
use App\Http\Controllers\Dashboard\Peminjamanbuku\HapuspeminjamanbukuController;
use App\Http\Controllers\Dashboard\Peminjamanbuku\MainController as PeminjamanbukuMainController;
use App\Http\Controllers\Dashboard\Peminjamanbuku\TambahpeminjamanbukuController;
use App\Http\Controllers\Dashboard\Pengunjung\MainController as PengunjungMainController;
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

// GUEST (hanya yang belum login)
Route::middleware(['check-access'])->group(function () {
    Route::get('/', [MainController::class, 'index'])->name('landing');
    Route::post('/', [MainController::class, 'datatabledaftarbuku'])->name('datatabledaftarbuku');

    Route::get('/detailbuku/{id}', [MainController::class, 'show'])->name('detailbuku');

    Route::get('/pengunjung/tambahpengunjung', [MainController::class, 'pengunjung'])->name('pengunjung.tambahpengunjung');
    Route::post('/pengunjung/tambahpengunjung', [MainController::class, 'postpengunjung'])->name('pengunjung.postpengunjung');
});

// AUTH (semua route dashboard yang lama masuk ke sini)
Route::middleware(['sso'])->group(function () {
    Route::get('/dashboard', [MaindashboardController::class, 'index'])->name('dashboard');
    
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout'); //LOGOUT SSO

    Route::get('/daftarbuku', [DaftarbukuMainController::class, 'index'])->name('daftarbuku');
    Route::post('/daftarbuku/datatabledaftarbuku', [DaftarbukuMainController::class, 'datatabledaftarbuku'])->name('daftarbuku.datatabledaftarbuku');
    // tambah buku & kategori buku
    Route::get('/daftarbuku/tambahbuku', [DaftarbukuMainController::class, 'tambah'])->name('daftarbuku.tambah');
    Route::post('/daftarbuku/tambahbuku', [DaftarbukuMainController::class, 'create'])->name('daftarbuku.create');
    Route::post('/daftarbuku/tambahkategoribuku', [DaftarbukuMainController::class, 'createkategoribuku'])->name('kategoribuku.createkategoribuku');
    Route::post('/daftarbuku/tambahpenulisbuku', [DaftarbukuMainController::class, 'createpenulisbuku'])->name('penulisbuku.createpenulisbuku');
    Route::post('/daftarbuku/tambahpenerbitbuku', [DaftarbukuMainController::class, 'createpenerbitbuku'])->name('penerbitbuku.createpenerbitbuku');
    Route::post('/daftarbuku/tambahorderbuku', [DaftarbukuMainController::class, 'createorderbuku'])->name('orderbuku.createorderbuku');
    // edit buku
    Route::get('/daftarbuku/edit/{id}', [DaftarbukuMaincontroller::class, 'edit'])->name('daftarbuku.edit');
    Route::put('/daftarbuku/update/{id}', [DaftarbukuMaincontroller::class, 'update'])->name('daftarbuku.update');
    // hapus buku
    Route::post('/daftarbuku/hapusbuku', [DaftarbukuMainController::class, 'destroy'])->name('daftarbuku.destroy');

    // sirkulasi
    // peminjaman buku
    Route::get('/peminjamanbuku', [PeminjamanbukuMainController::class, 'index'])->name('peminjamanbuku');
    Route::post('/peminjamanbuku/datatablepeminjamanbuku', [PeminjamanbukuMainController::class, 'datatablepeminjamanbuku'])->name('peminjamanbuku.datatablepeminjamanbuku');
    Route::get('/peminjamanbuku/tambahpeminjamanbuku', [PeminjamanbukuMainController::class, 'tambah'])->name('peminjamanbuku.tambahpeminjamanbuku');
    // detail buku
    // Route::post('/peminjamanbuku/confirmpengembalianbuku', [EditpeminjamanbukuController::class, 'confirmpengembalianbuku'])->name('peminjamanbuku.confirmpengembalianbuku');
    // Route::post('/peminjamanbuku/confirmperpanjangpengembalianbuku', [EditpeminjamanbukuController::class, 'confirmperpanjangpengembalianbuku'])->name('peminjamanbuku.confirmperpanjangpengembalianbuku');

    // inventaris
    // daftar buku
    Route::get('/inventaris/daftarbuku', [InventarisDaftarbukuMainController::class, 'index'])->name('inventaris.daftarbuku');
    Route::post('/inventaris/datatabledaftarbuku', [InventarisDaftarbukuMainController::class, 'datatabledaftarbuku'])->name('inventaris.datatabledaftarbuku');

    // laporan
    // pengunjung
    Route::get('/pengunjung', [PengunjungMainController::class, 'index'])->name('pengunjung.daftarpengunjung');
    Route::post('/pengunjung/datatablepengunjung', [PengunjungMainController::class, 'datatablepengunjung'])->name('pengunjung.datatablepengunjung');

    // manajemen pengguna
    // role
    Route::get('/role', [RoleController::class, 'index'])->name('role');
    Route::post('/role/datatablerole', [RoleController::class, 'datatablerole'])->name('role.datatablerole');
    Route::post('/role', [TambahdataroleController::class, 'create'])->name('role.create');
    // pengguna
    Route::get('/pengguna', [PenggunaController::class, 'index'])->name('pengguna');
    Route::post('/pengguna/datatablepengguna', [PenggunaController::class, 'datatablepengguna'])->name('pengguna.datatablepengguna');
    Route::get('/pengguna/tambahpengguna', [TambahdatapenggunaController::class, 'tambahpengguna'])->name('pengguna.tambahpengguna');
    Route::post('/pengguna/tambahpengguna', [TambahdatapenggunaController::class, 'create'])->name('pengguna.create');
});
