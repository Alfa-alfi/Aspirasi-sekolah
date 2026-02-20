<?php

use App\Http\Controllers\AspirasiController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ResponseController;
use App\Http\Controllers\UserController;

// atau cara mudah yaitu, use App\Http\Controller\ { 
// AspirasiController, AuthController, ResponController, UserController, 
// }; 
// php artisan route:list

// Route::get('auth/login', [App\Http\Controllers\AuthController::class, 'showLoginForm'])->name('login');

Route::get('auth/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('auth/postLogin', [AuthController::class, 'login'])->name('postLogin');

Route::middleware(['auth'])->group(function () {
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    // Halaman dashboard aspirasi (semua user bisa lihat aspirasi)
    Route::get('/aspirasi', [AspirasiController::class, 'index'])->name('aspirasi.index');

    // Resource route aspirasi (CRUD aspirasi)
    Route::resource('aspirasi', AspirasiController::class);

    // Tambah response ke aspirasi
    Route::post('/aspirasi/{aspirasi}/responses', [ResponseController::class, 'store'])->name('responses.store');

    // Khusus admin: update status aspirasi + kelola akun user
    Route::middleware(['CekRole:admin'])->group(function () {
        Route::post('/aspirasi/{aspirasi}/update-status', [AspirasiController::class, 'updateStatus'])->name('aspirasi.updateStatus');
        Route::resource('user', UserController::class);
    });
});

// Route home diarahkan ke dashboard aspirasi
Route::get('/', [AspirasiController::class, 'index'])->middleware('auth')->name('home');
