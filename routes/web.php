<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SpkController;
use App\Http\Controllers\KaryawanController;

use App\Http\Controllers\AuthController;

// Autentikasi
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.post')->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Public Landing Page
Route::get('/', function () {
    return view('welcome');
})->name('landing');

// Protected Routes
Route::middleware('auth')->group(function () {
    // Halaman Dashboard: Menampilkan hasil kalkulasi SPK secara otomatis
    Route::get('/dashboard', [SpkController::class, 'index'])->name('spk.index');
    Route::get('/dashboard/export-pdf', [SpkController::class, 'exportPdf'])->name('spk.export-pdf');

    // Manajemen Data Karyawan (CRUD)
    Route::resource('karyawan', KaryawanController::class);

    // Manajemen Kriteria (CRUD)
    Route::resource('kriteria', App\Http\Controllers\KriteriaController::class)->parameters(['kriteria' => 'kriteria']);
});
