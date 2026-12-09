<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Las vistas usan Bootstrap 5: la paginación se dibuja con sus estilos.
        Paginator::useBootstrapFive();
    }
}
