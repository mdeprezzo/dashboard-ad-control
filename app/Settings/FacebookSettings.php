<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class FacebookSettings extends Settings
{
    public string $username;

    public string $password;

    public bool $status;
    
    public static function group(): string
    {
        return 'facebook';
    }
}