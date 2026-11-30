<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PengajuanController;

Route::get('/', [PengajuanController::class, 'index'])
    ->name('pengajuan.index');

Route::get('/pengajuan/create', [PengajuanController::class, 'create'])
    ->name('pengajuan.create');

Route::post('/pengajuan', [PengajuanController::class, 'store'])
    ->name('pengajuan.store');

Route::get('/pengajuan/{id}', [PengajuanController::class, 'show'])
    ->name('pengajuan.show');

// Mengubah status pengajuan
Route::patch('/pengajuan/{id}/status', [PengajuanController::class, 'updateStatus'])
    ->name('pengajuan.updateStatus');
