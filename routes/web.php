<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Dashboard\Daftaranggota\MainController as DaftaranggotaMainController;
use App\Http\Controllers\Dashboard\Daftarbuku\EditbukuController;
use App\Http\Controllers\Dashboard\Daftarbuku\HapusbukuController;
use App\Http\Controllers\Dashboard\Daftarbuku\MainController as DaftarbukuMainController;
use App\Http\Controllers\Dashboard\Daftarbuku\TambahbukuController;
use App\Http\Controllers\Dashboard\Inventaris\Daftarbuku\MainController as InventarisDaftarbukuMainController;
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

// GUEST
Route::middleware(['check-access'])->group(function () {
    Route::view('/', 'layouts.landing')->name('landing');
});

// AUTH
Route::middleware(['sso'])->group(function () {
    Route::get('/dasbor', [MainController::class, 'index'])->name('dasbor');
    Route::post('/user/logout', [MainController::class, 'logout'])->name('logout');
});
// // pengujung
// Route::get('/pengunjung/tambahpengunjung', [MainController::class, 'pengunjung'])->name('pengunjung.tambahpengunjung');
// Route::post('/pengunjung/tambahpengunjung', [MainController::class, 'postpengunjung'])->name('pengunjung.postpengunjung');

// Route::get('/', [MainController::class, 'index']);
// Route::post('/', [MainController::class, 'datatabledaftarbuku'])->name('datatabledaftarbuku');
// Route::get('/detailbuku/{id}', [MainController::class, 'show'])->name('detailbuku');

// // Route Auth
// Route::group(['middleware' => 'guest'], function () {
//     Route::get('/login', [LoginController::class, 'index'])->name('login');
//     Route::post('/login', [LoginController::class, 'authenticate'])->name('authenticate');
//     // Route::get('/register', [RegisterController::class, 'index'])->name('register');
//     // Route::post('/register', [RegisterController::class, 'create'])->name('postregister');
// });

// // Route Guest
// Route::group(['middleware' => 'auth'], function () {
//     Route::post('/logout', [LogoutController::class, 'logout'])->name('logout');

//     Route::get('/daftarbuku', [DaftarbukuMainController::class, 'index'])->name('daftarbuku');
//     Route::post('/daftarbuku/datatabledaftarbuku', [DaftarbukuMainController::class, 'datatabledaftarbuku'])->name('daftarbuku.datatabledaftarbuku');
//     // tambah buku & kategori buku
//     Route::get('/daftarbuku/tambahbuku', [Tambahbukucontroller::class, 'index'])->name('daftarbuku.tambahbuku');
//     Route::post('/daftarbuku/tambahbuku', [Tambahbukucontroller::class, 'create'])->name('daftarbuku.create');
//     Route::post('/daftarbuku/tambahkategoribuku', [Tambahbukucontroller::class, 'tambahkategoribuku'])->name('daftarbuku.tambahkategoribuku');
//     // edit buku
//     Route::get('/daftarbuku/edit/{id}', [Editbukucontroller::class, 'edit'])->name('daftarbuku.edit');
//     Route::put('/daftarbuku/update/{id}', [Editbukucontroller::class, 'update'])->name('daftarbuku.update');
//     // hapus buku
//     Route::post('/daftarbuku/hapusbuku', [Hapusbukucontroller::class, 'destroy'])->name('daftarbuku.destroy');

//     // anggota
//     // daftar anggota
//     Route::get('/daftaranggota', [DaftaranggotaMainController::class, 'index'])->name('daftaranggota');
//     Route::post('/daftaranggota/datatabledaftaranggota', [DaftaranggotaMainController::class, 'datatabledaftaranggota'])->name('daftaranggota.datatabledaftaranggota');
//     Route::get('/daftaranggota/tambahdaftarnggota', [DaftaranggotaMainController::class, 'tambahdaftaranggota'])->name('daftaranggota.tambahdaftaranggota');
//     Route::post('/daftaranggota/tambahdaftarnggota', [DaftaranggotaMainController::class, 'create'])->name('daftaranggota.create');
//     Route::get('/daftaranggota/edit/{id}', [DaftaranggotaMainController::class, 'edit'])->name('daftaranggota.edit');
//     Route::put('/daftaranggota/update/{id}', [DaftaranggotaMainController::class, 'update'])->name('daftaranggota.update');

//     // sirkulasi
//     // peminjaman buku
//     Route::get('/peminjamanbuku', [PeminjamanbukuMainController::class, 'index'])->name('peminjamanbuku');
//     Route::post('/peminjamanbuku/datatablepeminjamanbuku', [PeminjamanbukuMainController::class, 'datatablepeminjamanbuku'])->name('peminjamanbuku.datatablepeminjamanbuku');
//     // tambah peminjaman buku & kategori peminjaman buku
//     Route::get('/peminjamanbuku/tambahpeminjamanbuku', [TambahpeminjamanbukuController::class, 'index'])->name('peminjamanbuku.tambahpeminjamanbuku');
//     Route::post('/peminjamanbuku/tambahpeminjamanbuku', [TambahpeminjamanbukuController::class, 'create'])->name('peminjamanbuku.create');
//     Route::post('/getdatabukufromisbn', [TambahpeminjamanbukuController::class, 'getdatabukufromisbn'])->name('getdatabukufromisbn');
//     Route::post('/getdatabukufromisbnpeminjamanbuku', [TambahpeminjamanbukuController::class, 'getdatabukufromisbnpeminjamanbuku'])->name('getdatabukufromisbnpeminjamanbuku');
//     // detail buku
//     Route::get('/peminjamanbuku/detail/{id}', [EditpeminjamanbukuController::class, 'show'])->name('peminjamanbuku.detail');
//     Route::post('/peminjamanbuku/datatabledetailpeminjamanbuku', [EditpeminjamanbukuController::class, 'datatabledetailpeminjamanbuku'])->name('peminjamanbuku.datatabledetailpeminjamanbuku');
//     Route::post('/peminjamanbuku/confirmpengembalianbuku', [EditpeminjamanbukuController::class, 'confirmpengembalianbuku'])->name('peminjamanbuku.confirmpengembalianbuku');
//     Route::post('/peminjamanbuku/confirmperpanjangpengembalianbuku', [EditpeminjamanbukuController::class, 'confirmperpanjangpengembalianbuku'])->name('peminjamanbuku.confirmperpanjangpengembalianbuku');
//     // hapus buku
//     Route::post('/peminjamanbuku/hapusbuku', [HapuspeminjamanbukuController::class, 'destroy'])->name('peminjamanbuku.destroy');

//     // inventaris
//     // daftar buku
//     Route::get('/inventaris/daftarbuku', [InventarisDaftarbukuMainController::class, 'index'])->name('inventaris.daftarbuku');
//     Route::post('/inventaris/daftarbuku/datatabledaftarbuku', [InventarisDaftarbukuMainController::class, 'datatabledaftarbuku'])->name('inventaris.daftarbuku.datatabledaftarbuku');
//     // cetak label
//     Route::post('/inventaris/daftarbuku/getmodalcetaklabel', [InventarisDaftarbukuMainController::class, 'getmodalcetaklabel'])->name('inventaris.daftarbuku.getmodalcetaklabel');
//     Route::get('/inventaris/daftarbuku/cetaklabel', [InventarisDaftarbukuMainController::class, 'cetaklabel'])->name('inventaris.daftarbuku.cetaklabel');

//     // laporan
//     // pengunjung
//     Route::get('/pengunjung', [PengunjungMainController::class, 'index'])->name('pengunjung.daftarpengunjung');
//     Route::post('/pengunjung/datatablepengunjung', [PengunjungMainController::class, 'datatablepengunjung'])->name('pengunjung.datatablepengunjung');

//     // manajemen pengguna
//     // role
//     Route::get('/role', [RoleController::class, 'index'])->name('role');
//     Route::post('/role/datatablerole', [RoleController::class, 'datatablerole'])->name('role.datatablerole');
//     Route::post('/role', [TambahdataroleController::class, 'create'])->name('role.create');
//     // pengguna
//     Route::get('/pengguna', [PenggunaController::class, 'index'])->name('pengguna');
//     Route::post('/pengguna/datatablepengguna', [PenggunaController::class, 'datatablepengguna'])->name('pengguna.datatablepengguna');
//     Route::get('/pengguna/tambahpengguna', [TambahdatapenggunaController::class, 'tambahpengguna'])->name('pengguna.tambahpengguna');
//     Route::post('/pengguna/tambahpengguna', [TambahdatapenggunaController::class, 'create'])->name('pengguna.create');
// });
