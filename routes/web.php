<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WisataController;
use App\Http\Controllers\UlasanController;

Route::get('/', [WisataController::class, 'index']);


Route::post('/', [UlasanController::class, 'store'])
    ->name('ulasan.store');
  Route::get('/ulasan/{ulasan}/edit', [UlasanController::class, 'edit'])
    ->name('ulasan.edit');
  Route::put('/ulasan/{ulasan}', [UlasanController::class, 'update'])
    ->name('ulasan.update');
  Route::delete('/ulasan/{ulasan}', [UlasanController::class, 'destroy'])
    ->name('ulasan.destroy');
