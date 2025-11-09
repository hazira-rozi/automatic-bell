<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BellEventController;

// Halaman utama: daftar semua event bel
Route::get('/', [BellEventController::class, 'index'])->name('bell.index');

// Tambah event baru
Route::post('/add', [BellEventController::class, 'store'])->name('bell.store');

// Hapus event
Route::delete('/delete/{id}', [BellEventController::class, 'destroy'])->name('bell.destroy');

// Update otomatis jadwal azan lewat API
Route::get('/update-azan', [BellEventController::class, 'updateAzan'])->name('bell.updateAzan');
