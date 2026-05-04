<?php

namespace App\Providers\Modules;

use Illuminate\Support\ServiceProvider;

class EngagementServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(
            \App\Modules\Engagement\Domain\QuoteProvider::class,
            \App\Modules\Engagement\Infrastructure\ExternalApi\DummyJsonQuoteProvider::class
        );
    }

    public function boot(): void
    {
        \Illuminate\Support\Facades\Event::listen(
            \App\Modules\AccessControl\Domain\AccessGranted::class,
            \App\Modules\Engagement\Application\AssignMotivationalQuote::class
        );
    }
}
