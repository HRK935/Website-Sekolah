<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Helpers\DashboardHelper;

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
        // Ensure the 'role' middleware alias is available (defensive: also declared in Kernel)
        if ($this->app->bound('router')) {
            $router = $this->app['router'];
            // aliasMiddleware is available on the router instance
            if (method_exists($router, 'aliasMiddleware')) {
                $router->aliasMiddleware('role', \App\Http\Middleware\RoleMiddleware::class);
            }
        }
    }
}
