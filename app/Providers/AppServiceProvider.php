<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\PengaturanWebsite;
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
            $pengaturanWebsite = PengaturanWebsite::first();

            $view->with('pengaturanWebsite', $pengaturanWebsite);
        });
    }
}