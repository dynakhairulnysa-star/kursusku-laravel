<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator; // <-- Tambahan untuk Pagination

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Menggunakan desain Pagination dari Bootstrap 5
        Paginator::useBootstrapFive(); 
    }
}