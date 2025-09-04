<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Pick ONE of these:
        Paginator::useBootstrapFive();   // Bootstrap 5
        // Paginator::useBootstrapFour(); // Bootstrap 4
        // Paginator::useTailwind();      // Tailwind (Laravel default)
    }
}
