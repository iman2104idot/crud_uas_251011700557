<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    // Menjalankan konfigurasi aplikasi
    public function register(): void
    {
        //
    }

    // Mengatur konfigurasi saat aplikasi dijalankan
    public function boot(): void
    {
        // Menggunakan tampilan pagination Bootstrap 5
        Paginator::useBootstrapFive();
    }
}