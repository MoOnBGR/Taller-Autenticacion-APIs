<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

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
        RateLimiter::for('api-ip', fn (Request $r) => Limit::perMinute(120)->by($r->ip()));

        RateLimiter::for('api-key', function (Request $r) {
            $key = $r->header('X-API-Key');
            return Limit::perMinute(60)->by($key ? 'key:'.hash('sha256', $key) : 'ip:'.$r->ip());
        });
    }
}
