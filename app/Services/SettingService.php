<?php

namespace App\Services;

use Illuminate\Support\Arr;
use App\Settings\FacebookSettings;
use App\Settings\StripeSettings;
use Symfony\Component\Process\Process;
use Symfony\Component\Process\Exception\ProcessFailedException;

class SettingService
{
    public static function storeFacebookLogin(FacebookSettings $settings, array $data = [])
    {
        $settings->username = Arr::get($data, 'username');
        $settings->password = Arr::get($data, 'password');

        $settings->save();
      
        $process = new Process([
            'node',
            config('services.facebook.login_filepath'),
            $settings->username,
            $settings->password,
        ]);
        
        $process->run();

        // Controllo sull'esito
        if (!$process->isSuccessful()) {
            throw new ProcessFailedException($process);
        }

        $output = $process->getOutput();
        return json_decode($output, true);      
    }

    public static function storeStripeKeys(StripeSettings $settings, array $data = [])
    {
        $settings->stripe_key = Arr::get($data, 'stripe_key');
        $settings->stripe_secret = Arr::get($data, 'stripe_secret');

        $settings->save();        
    }
}