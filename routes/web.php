<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PengajuanController;

Route::get('/', [PengajuanController::class, 'index'])
    ->name('pengajuan.index');
