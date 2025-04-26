<?php

namespace App\Jobs;

use App\Models\Report;
use App\Services\ReportService;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;

class ReportDataStore implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public Report $report, public array $items = [])
    {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        ReportService::saveItems(report: $this->report, items: $this->items);
    }
}
