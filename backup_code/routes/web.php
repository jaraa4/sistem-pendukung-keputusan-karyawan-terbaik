<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SpkController;

// Rute untuk menampilkan form input data karyawan dan tabel hasil
Route::get('/', [SpkController::class, 'index'])->name('spk.index');

// Rute untuk memproses kalkulasi algoritma SAW dan TOPSIS
Route::post('/calculate', [SpkController::class, 'calculate'])->name('spk.calculate');
