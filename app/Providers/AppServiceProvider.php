<?php

namespace App\Providers;

use App\Support\Plans\PlanCatalog;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(PlanCatalog::class, fn () => new PlanCatalog(config('plans', [])));
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        RateLimiter::for('public-qr', fn (Request $request) => [
            Limit::perMinute(40)->by($request->ip().'|qr|'.$request->route('token')),
        ]);

        RateLimiter::for('public-review', fn (Request $request) => [
            Limit::perMinute(60)->by($request->ip().'|review|'.$request->route('token')),
        ]);

        RateLimiter::for('public-click', fn (Request $request) => [
            Limit::perMinute(30)->by($request->ip().'|click|'.$request->route('token')),
        ]);

        RateLimiter::for('public-unsubscribe', fn (Request $request) => [
            Limit::perMinute(10)->by($request->ip().'|unsubscribe|'.$request->route('customer')),
        ]);
    }
}
