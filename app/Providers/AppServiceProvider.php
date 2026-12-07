<?php

namespace App\Providers;

use App\Models\Collection;
use App\Support\Seo\Seo;
use App\Support\Shop\Cart;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->scoped(Seo::class, fn () => new Seo);
        $this->app->scoped(Cart::class, fn () => new Cart);
    }

    public function boot(): void
    {
        View::composer(['layouts.site', 'site.*', 'partials.*'], function ($view) {
            static $collections;
            try {
                $collections ??= Collection::active()->with('media')->withCount(['products' => fn ($q) => $q->where('is_active', true)])->get();
            } catch (\Throwable) {
                $collections = collect();
            }
            $view->with('navCollections', $collections);
            $view->with('seo', app(Seo::class));
        });
    }
}
