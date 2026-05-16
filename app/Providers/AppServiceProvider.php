<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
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
        Paginator::useBootstrapFive();

        // Share hero background images across all views
        view()->composer('*', function ($view) {
            $heroImages = \Cache::remember('hero_background_images', 3600, function () {
                $heroBackgroundFolder = public_path('images/hero-backgrounds');
                $images = [];
                if (is_dir($heroBackgroundFolder)) {
                    foreach (glob($heroBackgroundFolder.'/*.{jpg,jpeg,png,gif,webp}', GLOB_BRACE) as $imagePath) {
                        $images[] = asset('images/hero-backgrounds/'.basename($imagePath));
                    }
                }
                return $images;
            });
            $view->with('heroBackgroundImages', $heroImages);
        });
    }
}
