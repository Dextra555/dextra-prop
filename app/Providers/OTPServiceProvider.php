<?php

namespace App\Providers;

use App\Contracts\OTPServiceInterface;
use App\Factories\OTPServiceFactory;
use Illuminate\Support\ServiceProvider;

class OTPServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton(OTPServiceInterface::class, function ($app) {
            return OTPServiceFactory::create();
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
