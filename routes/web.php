<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnalisisController;
use App\Http\Controllers\PerbandinganController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CushionController;

//======ROUTE USER========
Route::get('/', function () {
    return view('user.index');
})->name('beranda');

Route::get('/analisis',
[AnalisisController::class, 'index'])
     ->name('analisis');

Route::post('/analisis/proses',
    [AnalisisController::class, 'proses']
)->name('analisis.proses');

Route::get('/analisis/hasil/{id}',
[AnalisisController::class, 'hasil']
)->name('analisis.hasil');

Route::get('/perbandingan',
    [PerbandinganController::class, 'index']
)->name('perbandingan');

// ==========ROUTE ADMIN==========
Route::prefix('admin')->name('admin.')->group(function () {

    // Login - tidak perlu middleware
    Route::get('/login', [AuthController::class, 'showLogin'])
         ->name('login');
    Route::post('/login', [AuthController::class, 'login'])
         ->name('login.proses');

    // Logout & halaman lain - perlu middleware
    Route::middleware('auth.admin')->group(function () {

        Route::post('/logout', [AuthController::class, 'logout'])
             ->name('logout');

        Route::get('/dashboard', [DashboardController::class, 'index'])
             ->name('dashboard');

        Route::resource('cushion', CushionController::class);
    });
});

