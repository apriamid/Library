<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Namespace "layouts::" -> resources/layouts
        View::addNamespace('layouts', resource_path('layouts'));

        // Link pagination memakai gaya Bootstrap 5 (sesuai CSS yang dipakai)
        Paginator::useBootstrapFive();
    }
}
