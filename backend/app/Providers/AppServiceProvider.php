<?php

namespace App\Providers;

use App\Integrations\YouTube\RssYouTubeFeedGateway;
use App\Integrations\YouTube\YouTubeFeedGateway;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(YouTubeFeedGateway::class, RssYouTubeFeedGateway::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
