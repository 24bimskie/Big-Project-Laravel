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
        // Membagikan data profil utama dan urutan galeri ke semua view.
        View::composer('*', function ($view) {
            // Bagikan profil utama dan galeri agar dapat dipakai oleh halaman publik.
            $view->with('profilUtama', ProfilDesa::where('is_utama', true)->first()
                ?? ProfilDesa::latest()->first());
            $view->with('galeris', Galeri::orderBy('urutan')->latest('id')->take(8)->get());
        });
    }
}
