<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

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
        RateLimiter::for('login', static function (Request $request): Limit|array {
            $identifier = $request->input('identifier');
            $identifier = is_string($identifier) ? $identifier : '';
            $key = Str::transliterate(Str::lower(Str::limit($identifier, 255, '')).'|'.$request->ip());

            return [
                Limit::perMinute(5)->by('login-identity:'.$key),
                Limit::perMinute(30)->by('login-ip:'.$request->ip()),
            ];
        });
    }
}
