<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Vanilo\Product\Models\Product as BaseProduct;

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
        $this->app->concord->registerModel(
            BaseProduct::class, \App\Models\Product::class
        );
    }
}
