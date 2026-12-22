<?php

namespace App\Providers;

use App\Models\Galeri;
use App\Models\ProfilDesa;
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
        View::composer('*', function ($view) {
            $view->with('profilUtama', ProfilDesa::where('is_utama', true)->first()
                ?? ProfilDesa::latest()->first());
            $view->with('galeris', Galeri::orderBy('urutan')->latest('id')->get());
        });
    }
}
