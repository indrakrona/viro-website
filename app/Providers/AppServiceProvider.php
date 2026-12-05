<?php

namespace App\Providers;

use App\Models\Brand;
use App\Support\Seo\Seo;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->scoped(Seo::class, fn () => new Seo);
    }

    public function boot(): void
    {
        View::composer(['layouts.site', 'site.*', 'components.*'], function ($view) {
            static $brands;
            try {
                $brands ??= Brand::active()->with('media')->get();
            } catch (\Throwable) {
                $brands = collect();
            }
            $view->with('navBrands', $brands);
            $view->with('seo', app(Seo::class));
        });
    }
}
