<?php

namespace App\Jobs;

use App\Models\ReportReminderEmail;
use App\Models\ReminderEmailTemplate;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Enums\ReportReminderEmailStatusEnum;
use App\Services\ReportService;

class ReportReminderHandler implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public array $reportItems = [])
    {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        foreach ($this->reportItems as $reportItem) {
            ReportService::handleReminders(reportItem: $reportItem);
        }
    }
}
