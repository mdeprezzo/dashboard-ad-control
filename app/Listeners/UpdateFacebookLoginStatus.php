<?php

namespace App\Listeners;

use Illuminate\Support\Arr;
use App\Events\FacebookLogin;
use Symfony\Component\Process\Process;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;

class UpdateFacebookLoginStatus implements ShouldQueue
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(FacebookLogin $event): void
    {
        $scriptPath = config('services.facebook.check_login_filepath');
        $storagePath = config('services.facebook.login_stored_filepath');
        
        $process = new Process(['node', $scriptPath, $storagePath]);
        $process->run();
        
        if (!$process->isSuccessful()) {
            
        } else {
            $stdout = trim($process->getOutput());
            $stderr = trim($process->getErrorOutput());
            
            $data = match (!empty($stdout)) {
                true => json_decode($stdout, true),
                default => json_decode($stderr, true)
            };

            $event->settings->status = Arr::get($data, 'status', false);
            $event->settings->save();  
        }      
    }
}
