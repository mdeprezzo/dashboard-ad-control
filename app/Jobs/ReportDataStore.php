<?php

namespace App\Jobs;

use App\Services\ReportService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class ReportDataStore implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public array $items = [])
    {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        ReportService::save(items: $this->items);
    }
}
