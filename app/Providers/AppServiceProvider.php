<?php

namespace App\Providers;

use Admin9\OidcServer\Http\Controllers\OidcController;
use App\Http\Controllers\Auth\OidcLogoutController;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(OidcController::class, OidcLogoutController::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
