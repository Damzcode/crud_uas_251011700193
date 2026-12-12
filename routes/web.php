<?php
use App\Http\Controllers\{AuthController, HomeController, PasienController};
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'form'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/admin/laporan/pdf', [PasienController::class, 'pdf'])->name('pasien.pdf');
    Route::resource('admin/pasien', PasienController::class)->names('pasien');
});