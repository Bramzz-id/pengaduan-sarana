<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AspirationController;
// use App\Http\Controllers\FeedbackController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;

// Jika ingin saat buka domain pertama kali langsung ke login:
Route::get('/', function () {
    return redirect()->route('login');
});

// Gunakan URL /login agar jelas bedanya dengan halaman utama (/)
Route::get('/login', function () {
    return view('login.login');
})->name('login');

Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

// Form Register
Route::get('/register', [RegisterController::class, 'index'])->name('register');
Route::post('/register', [RegisterController::class, 'store']);

// Middleware Admin dan Siswa
Route::middleware('auth')->group(function () {
    // Siswa
    Route::get('/siswa', [AspirationController::class, 'indexSiswa'])->name('siswa.index');
    Route::post('/aspirasi', [AspirationController::class, 'store'])->name('aspirasi.store');
    Route::get('/aspirasi/{id}/edit', [AspirationController::class, 'edit'])->name('aspirasi.edit');
    Route::put('/aspirasi/{id}', [AspirationController::class, 'update'])->name('aspirasi.update');
    Route::delete('/aspirasi/{id}', [AspirationController::class, 'destroy'])->name('aspirasi.destroy');

    // Admin
    Route::get('/admin', [AspirationController::class, 'indexAdmin'])->name('admin.index');
    Route::post('/admin/status/{id}', [AspirationController::class, 'updateStatus'])->name('admin.status');
});
