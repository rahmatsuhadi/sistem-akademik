<?php

namespace App\Providers;

use App\Models\TahunAjaran;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer(['layouts.app', 'layouts.navigation', 'layouts.header', 'dashboard.*'], function ($view) {
            $view->with('activeTahunAjaran', rescue(fn () => TahunAjaran::active()->first(), null, false));
        });
    }
}
