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
        // Intentionally left empty. Middleware aliasing is handled in boot() and Kernel.
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Ensure router knows the middleware alias in case kernel mapping isn't loaded
        if ($this->app->bound('router')) {
            $this->app['router']->aliasMiddleware('is_admin', \App\Http\Middleware\IsAdmin::class);
        }
    }
}
