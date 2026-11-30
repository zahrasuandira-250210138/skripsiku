<?php

use App\Http\Controllers\PengajuanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminDosenController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', function () {
    return redirect()->route('pengajuan.index');
})->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {

    // Daftar pengajuan
    Route::get('/pengajuan', [PengajuanController::class, 'index'])
        ->name('pengajuan.index');

    // Fitur khusus mahasiswa
    Route::middleware('role:mahasiswa')->group(function () {

        Route::get('/pengajuan/create', [PengajuanController::class, 'create'])
            ->name('pengajuan.create');

        Route::post('/pengajuan', [PengajuanController::class, 'store'])
            ->name('pengajuan.store');

        Route::get('/pengajuan/{id}/edit', [PengajuanController::class, 'edit'])
            ->name('pengajuan.edit');

        Route::put('/pengajuan/{id}', [PengajuanController::class, 'update'])
            ->name('pengajuan.update');

        Route::delete('/pengajuan/{id}', [PengajuanController::class, 'destroy'])
            ->name('pengajuan.destroy');
    });

    // Detail pengajuan
    Route::get('/pengajuan/{id}', [PengajuanController::class, 'show'])
        ->name('pengajuan.show');

    // Perubahan status khusus dosen
    Route::patch('/pengajuan/{id}/status', [PengajuanController::class, 'updateStatus'])
        ->middleware('role:dosen')
        ->name('pengajuan.updateStatus');

    // Fitur khusus admin untuk mengelola akun dosen
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {

        Route::get('/dosen', [AdminDosenController::class, 'index'])
            ->name('dosen.index');

        Route::get('/dosen/create', [AdminDosenController::class, 'create'])
            ->name('dosen.create');

        Route::post('/dosen', [AdminDosenController::class, 'store'])
            ->name('dosen.store');

        Route::get('/dosen/{id}/edit', [AdminDosenController::class, 'edit'])
            ->name('dosen.edit');

        Route::put('/dosen/{id}', [AdminDosenController::class, 'update'])
            ->name('dosen.update');

        Route::delete('/dosen/{id}', [AdminDosenController::class, 'destroy'])
            ->name('dosen.destroy');
    });

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__.'/auth.php';