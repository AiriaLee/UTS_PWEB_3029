<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

// Public routes
Route::get('/', [PageController::class, 'login'])->name('login');
Route::post('/login', [PageController::class, 'authenticate'])->name('login.post');

// Protected routes
Route::get('/masuk', [PageController::class, 'dashboard'])->name('dashboard');
Route::get('/pengelolaan', [PageController::class, 'pengelolaan'])->name('pengelolaan');
Route::get('/profile', [PageController::class, 'profile'])->name('profile');
Route::get('/logout', [PageController::class, 'logout'])->name('logout');

// Routes untuk CRUD Stok
Route::post('/stok-telur/tambah', [PageController::class, 'tambahStokTelur'])->name('stok-telur.tambah');
Route::post('/stok-telur/update/{id}', [PageController::class, 'updateStokTelur'])->name('stok-telur.update');
Route::post('/stok-telur/hapus/{id}', [PageController::class, 'hapusStokTelur'])->name('stok-telur.hapus');

Route::post('/stok-pakan/tambah', [PageController::class, 'tambahStokPakan'])->name('stok-pakan.tambah');
Route::post('/stok-pakan/update/{id}', [PageController::class, 'updateStokPakan'])->name('stok-pakan.update');
Route::post('/stok-pakan/hapus/{id}', [PageController::class, 'hapusStokPakan'])->name('stok-pakan.hapus');
