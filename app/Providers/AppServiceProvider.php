<?php

namespace App\Providers;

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
        // Debug mode shows detailed error pages that can expose configuration
        // and secrets. Never allow it in production, even if APP_DEBUG is set.
        if ($this->app->isProduction()) {
            config(['app.debug' => false]);
        }
    }
}
