<?php

use App\Http\Controllers\PengajuanController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', function () {
    return redirect()->route('pengajuan.index');
})->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::get('/pengajuan', [PengajuanController::class, 'index'])
        ->name('pengajuan.index');

    // Fitur khusus mahasiswa
    Route::middleware('role:mahasiswa')->group(function () {

        Route::get('/pengajuan/create', [PengajuanController::class, 'create'])
            ->name('pengajuan.create');

        Route::post('/pengajuan', [PengajuanController::class, 'store'])
            ->name('pengajuan.store');

        // Edit pengajuan
        Route::get('/pengajuan/{id}/edit', [PengajuanController::class, 'edit'])
            ->name('pengajuan.edit');

        // Simpan perubahan pengajuan
        Route::put('/pengajuan/{id}', [PengajuanController::class, 'update'])
            ->name('pengajuan.update');

        // Hapus pengajuan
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

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__.'/auth.php';
