<?php

use App\Http\Controllers\PengajuanController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Halaman utama
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Dashboard setelah login
Route::get('/dashboard', function () {
    return redirect()->route('pengajuan.index');
})->middleware('auth')->name('dashboard');

// Halaman yang membutuhkan login
Route::middleware('auth')->group(function () {

    // Pengajuan untuk mahasiswa dan dosen
    Route::get('/pengajuan', [PengajuanController::class, 'index'])
        ->name('pengajuan.index');

    // Khusus mahasiswa
    Route::middleware('role:mahasiswa')->group(function () {

        Route::get('/pengajuan/create', [PengajuanController::class, 'create'])
            ->name('pengajuan.create');

        Route::post('/pengajuan', [PengajuanController::class, 'store'])
            ->name('pengajuan.store');
    });

    // Detail pengajuan
    Route::get('/pengajuan/{id}', [PengajuanController::class, 'show'])
        ->name('pengajuan.show');

    // Khusus dosen
    Route::patch('/pengajuan/{id}/status', [PengajuanController::class, 'updateStatus'])
        ->middleware('role:dosen')
        ->name('pengajuan.updateStatus');

    // Profil pengguna
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

// Route login dan registrasi Breeze
require __DIR__.'/auth.php';
