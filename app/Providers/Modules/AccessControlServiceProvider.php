<?php

namespace App\Providers\Modules;

use Illuminate\Support\ServiceProvider;

class AccessControlServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(
            \App\Modules\AccessControl\Domain\CheckInRepository::class,
            \App\Modules\AccessControl\Infrastructure\EloquentCheckInRepository::class
        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
