<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Response;

Route::get('/Apipenjualan', [PenjualanController::class, 'listData']);

// Pertemuan IX: join dalam format JSON
Route::get('/peminjaman/inner', [PeminjamanController::class, 'innerJson']);
Route::get('/peminjaman/left', [PeminjamanController::class, 'leftJson']);
Route::get('/peminjaman/right', [PeminjamanController::class, 'rightJson']);
Route::get('/peminjaman/aktif', [PeminjamanController::class, 'aktifJson']);
Route::get('/peminjaman/jumlah', [PeminjamanController::class, 'jumlahJson']);