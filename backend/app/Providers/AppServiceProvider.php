<?php

namespace App\Providers;

use App\Models\Category;
use App\Payments\PaymentManager;
use App\Support\Cart;
use App\Support\Money;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(PaymentManager::class);
    }

    public function boot(): void
    {
        Paginator::useTailwind();

        // Data every store page needs (header, menu, footer).
        View::composer('components.layouts.store', function ($view) {
            $view->with([
                // Plain arrays: the cache doesn't unserialize model objects.
                'navCategories' => Cache::remember('nav-categories', 600, fn () => Category::active()->get(['name', 'slug'])->toArray()),
                'cartCount' => Cart::count(),
                'currentCountry' => Money::country(),
            ]);
        });
    }
}
