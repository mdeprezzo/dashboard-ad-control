<?php

namespace App\Providers;

use Stripe\Stripe;
use App\Settings\StripeSettings;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Http\Resources\Json\JsonResource;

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
        Vite::prefetch(concurrency: 3);

        RateLimiter::for('contact-sellers', function () {
            return Limit::perMinute(20);
        });        

        JsonResource::withoutWrapping();

        // Recupera i settings tramite Spatie
        $paymentSettings = app(StripeSettings::class);

        if (!empty($paymentSettings->stripe_secret)) {
            Stripe::setApiKey($paymentSettings->stripe_secret);
        }        
    }
}
