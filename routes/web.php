<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AutentikasiController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\PeminjamanController;

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

Route::get('/', [AutentikasiController::class, 'tampilLogin']);

Route::post('/proses-login', [AutentikasiController::class, 'prosesLogin']);

Route::get('/register', [AutentikasiController::class, 'tampilRegister']);

Route::post('/proses-register', [AutentikasiController::class, 'prosesRegister']);

Route::get('/logout', [AutentikasiController::class, 'logout']);


/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware(['admin'])->group(function () {

    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    });

    Route::resource('/admin/buku', BukuController::class);
    Route::resource('/admin/kategori', KategoriController::class);
    Route::resource('/admin/anggota', AnggotaController::class);
});

Route::middleware(['petugas'])->group(function () {

    Route::get('/petugas/dashboard', function () {
        return view('petugas.dashboard');
    });
    Route::resource('/petugas/buku', BukuController::class);
    Route::resource('/admin/peminjaman', PeminjamanController::class);
    Route::get(
        '/petugas/pengembalian',
        [PeminjamanController::class, 'pengembalianIndex']
    );

    Route::get(
        '/petugas/pengembalian/{id}',
        [PeminjamanController::class, 'pengembalian']
    );
});
