<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\AdminMiddleware;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * Define your route model bindings, pattern filters, etc.
     */
    public function boot(): void
    {
        // Registering the 'admin' middleware for use in the application
        Route::middlewareGroup('admin', [
            AdminMiddleware::class,
        ]);

        // Optionally, you could apply the middleware globally or to specific routes here
        // Route::middleware(['admin'])->group(function () {
        //    // Define routes that need admin check
        // });

        // parent::boot();
    }

    /**
     * Define the routes for your application.
     */
    public function map(): void
    {
        $this->mapWebRoutes();
        // Other route mappings...
    }
}
