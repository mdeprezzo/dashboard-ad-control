<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class StripeSettings extends Settings
{
    public string $stripe_key;

    public string $stripe_secret;

    public static function group(): string
    {
        return 'stripe';
    }
}