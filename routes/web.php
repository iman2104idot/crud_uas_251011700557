<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\TempatKulinerController;
use App\Http\Controllers\DetailTempatKulinerController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\OutletController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\ContactMessageController;

// Halaman utama website
Route::get('/', [HomeController::class, 'index'])->name('home');
// Halaman detail tempat kuliner
Route::get('/tempat-kuliner/{id}', [DetailTempatKulinerController::class, 'show'])
    ->name('tempat-kuliner.detail');
// Halaman daftar tempat kuliner dalam bentuk peta
Route::get('/outlet', [OutletController::class, 'index'])
    ->name('outlet');

// Halaman Contact Us
Route::get('/contact-us', [ContactController::class, 'index'])
    ->name('contact');
// Proses pengiriman pesan Contact Us
Route::post('/contact-us', [ContactController::class, 'store'])
    ->name('contact.store');

// Halaman login administrator
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');

// Proses login administrator
Route::post('/login', [AuthController::class, 'login'])->name('login.process');

// Halaman yang hanya bisa diakses admin
Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {

    // Dashboard administrator
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // CRUD data tempat kuliner
    Route::resource('/tempat-kuliner', TempatKulinerController::class);

    // Proses logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
    // Route untuk mencetak laporan tempat kuliner dalam PDF
    Route::get('/laporan/pdf', [LaporanController::class, 'cetak'])
        ->name('laporan.pdf');

    // Mengelola pesan Contact Us
Route::get('/contact', [ContactMessageController::class, 'index'])
    ->name('contact.index');

Route::delete('/contact/{id}', [ContactMessageController::class, 'destroy'])
    ->name('contact.destroy');
});