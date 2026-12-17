<?php

namespace App\Providers;

use App\Models\ProfilDesa;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('*', function ($view) {
            $view->with('profilUtama', ProfilDesa::where('is_utama', true)->first()
                ?? ProfilDesa::latest()->first());
        });
    }
}
