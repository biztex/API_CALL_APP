<?php

namespace App\Providers;

use App\Http\Middleware\AdminAuth;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        parent::boot();

        // Alias middleware for admin routes
        Route::aliasMiddleware('admin.auth', AdminAuth::class);
    }
}
