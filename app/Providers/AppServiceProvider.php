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
        $this->app->bind(
            'App\Repositories\Interfaces\AuthRepositoryInterface',
            'App\Repositories\AuthRepository'
        );

        $this->app->bind(
            'App\Services\Interfaces\AuthServiceInterface',
            'App\Services\AuthService'
        );

         $this->app->bind(
            'App\Repositories\Interfaces\BookingRepositoryInterface',
            'App\Repositories\BookingRepository'
        );

        $this->app->bind(
            'App\Services\Interfaces\BookingServiceInterface',
            'App\Services\BookingService'
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
