
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PengajuanController;

Route::get('/', [PengajuanController::class, 'index'])
    ->name('pengajuan.index');

Route::get('/pengajuan/create', [PengajuanController::class, 'create'])
    ->name('pengajuan.create');

Route::post('/pengajuan', [PengajuanController::class, 'store'])
    ->name('pengajuan.store');
