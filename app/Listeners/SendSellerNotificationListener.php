<?php

namespace App\Listeners;

use App\Models\ReportItem;
use App\Events\ContactSeller;
use App\Services\ReportService;
use App\Models\ReportReminderEmail;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Process\Process;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Symfony\Component\Process\Exception\ProcessFailedException;

class SendSellerNotificationListener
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
    public function handle(ContactSeller $event): void
    {
        ReportService::contactSeller(reportReminderEmail: $event->reportReminderEmail);
    }
}
