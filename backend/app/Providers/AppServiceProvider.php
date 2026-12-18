<?php

namespace App\Providers;

use App\Integrations\YouTube\RssYouTubeFeedGateway;
use App\Integrations\YouTube\YouTubeFeedGateway;
use App\Models\Content\VideoTheme;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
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
        View::composer('public.*', function ($view): void {
            $view->with('footerThemes', VideoTheme::query()->active()->orderBy('sort_order')->get());
        });

        RateLimiter::for('login', fn (Request $request) => Limit::perMinute(5)->by($request->ip()));

        RateLimiter::for('api', fn (Request $request) => Limit::perMinute(60)->by($request->ip()));

        RateLimiter::for('views', fn (Request $request) => Limit::perMinute(10)->by($request->ip()));

        RateLimiter::for('contact', fn (Request $request) => Limit::perMinute(3)->by($request->ip()));
    }
}
