<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DataPesanController;

Route::get('/', [DataPesanController::class, 'index'])->name('data-pesan.index');
Route::post('/data-pesan/import', [DataPesanController::class, 'import'])->name('data-pesan.import');
Route::get('/data-pesan/template', [DataPesanController::class, 'template'])->name('data-pesan.template');

