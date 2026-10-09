<?php

namespace App\Providers;

use App\Services\SantriService;
use App\Services\TahunAjaranService;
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
    public function boot(SantriService $santriService, TahunAjaranService $tahunAjaranService): void
    {
        View::composer(['layouts.app', 'layouts.navigation', 'layouts.header', 'dashboard.*'], function ($view) use ($santriService, $tahunAjaranService) {
            $view->with('activeTahunAjaran', rescue(fn () => $tahunAjaranService->getActive(), null, false));
            $view->with('totalSantri', rescue(fn () => $santriService->getTotalActiveCount(), 0, false));
        });
    }
}
