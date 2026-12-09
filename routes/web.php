<?php

use App\Http\Controllers\BukuController;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\MatakuliahController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// ===== Pertemuan 2 =====
Route::get('/', function () {
    return view('welcome');
});

Route::get('/halo', function () {
    return 'Halo, selamat datang di Laravel 13!';
});

Route::get('/waktu', fn () => now()->format('d-m-Y H:i:s'));

Route::get('/profil/{nama}', function (string $nama) {
    return "Halo, {$nama}!";
});

Route::get('/kategori/{nama?}', function (?string $nama = 'semua') {
    return "Menampilkan kategori: {$nama}";
});

Route::get('/kelas/{kode}/mahasiswa/{nim}', function (string $kode, string $nim) {
    return "Kelas {$kode}, NIM {$nim}";
});
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{id}', [ProductController::class, 'show']);

Route::get('/pengguna/{username}', function (string $username) {
    return "Pengguna: {$username}";
})->whereAlpha('username');

Route::get('/kode/{kode}', function (string $kode) {
    return "Kode: {$kode}";
})->where('kode', '[A-Z]{3}[0-9]{2}');

Route::view('/tentang', 'tentang')->name('tentang');

Route::get('/kontak', function () {
    return view('kontak', ['email' => 'info@kampus.ac.id']);
})->name('kontak');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', fn () => 'Dashboard Admin')->name('dashboard');
    Route::get('/pengaturan', fn () => 'Pengaturan Admin')->name('pengaturan');
});

// ===== Pertemuan 3: persis modul =====
Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index');
Route::get('/produk/{id}', [ProdukController::class, 'show'])->name('produk.show');
Route::resource('produk', ProdukController::class); // 7 route CRUD sekaligus

Route::get('/profil', [MahasiswaController::class, 'profil'])->name('mahasiswa.profil');
Route::get('/mahasiswa', [MahasiswaController::class, 'daftar'])->name('mahasiswa.daftar');
Route::get('/mahasiswa/{nim}', [MahasiswaController::class, 'detail'])->name('mahasiswa.detail');

// ===== Pertemuan 5, 6, dan 7: Jurusan =====
Route::get('/jurusan', [JurusanController::class, 'index'])
    ->name('jurusan.index');
Route::get('/jurusan/create', [JurusanController::class, 'create'])
    ->name('jurusan.create');
Route::post('/jurusan', [JurusanController::class, 'store'])
    ->name('jurusan.store');
Route::get('/jurusan/{id}', [JurusanController::class, 'show'])
    ->name('jurusan.show');

// Pertemuan 7: Update
Route::get('/jurusan/{jurusan}/edit', [JurusanController::class, 'edit'])
    ->name('jurusan.edit');
Route::put('/jurusan/{jurusan}', [JurusanController::class, 'update'])
    ->name('jurusan.update');

// ===== Tugas: Mata Kuliah =====
Route::get('/matakuliah', [MatakuliahController::class, 'index'])
    ->name('matakuliah.index');
Route::get('/matakuliah/create', [MatakuliahController::class, 'create'])
    ->name('matakuliah.create');
Route::post('/matakuliah', [MatakuliahController::class, 'store'])
    ->name('matakuliah.store');
Route::get('/matakuliah/{id}', [MatakuliahController::class, 'show'])
    ->name('matakuliah.show');

// ===== Buku =====
Route::get('/buku', [BukuController::class, 'index'])
    ->name('buku.index');
Route::get('/buku/create', [BukuController::class, 'create'])
    ->name('buku.create');
Route::post('/buku', [BukuController::class, 'store'])
    ->name('buku.store');

// ===== Pertemuan IX: Join Eloquent =====
Route::controller(PeminjamanController::class)->group(function () {
    Route::get('/inner', 'inner');
    Route::get('/left', 'left');
    Route::get('/relasi', 'relasi');
    Route::get('/aktif', 'aktif');
    Route::get('/jumlah', 'jumlah');
});

// ===== 3.6 Redirect dan Fallback (paling bawah) =====
Route::redirect('/beranda', '/');

Route::fallback(function () {
    return response('Halaman tidak ditemukan (kustom).', 404);
});