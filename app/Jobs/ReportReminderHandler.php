<?php

namespace App\Jobs;

use App\Models\ReportReminderEmail;
use App\Models\ReminderEmailTemplate;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Enums\ReportReminderEmailStatusEnum;
use App\Services\ReportService;
use Illuminate\Database\Eloquent\Collection;

class ReportReminderHandler implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public Collection $reportItems)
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
