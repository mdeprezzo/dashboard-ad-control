<?php

namespace App\Jobs;

use Illuminate\Support\Str;
use App\Enums\PlatformsEnum;
use App\Imports\ReportImport;
use App\Jobs\ReportDataStore;
use App\Services\ReportService;
use App\Enums\CompliantStatusEnum;
use Illuminate\Support\Facades\Storage;
use Spatie\SimpleExcel\SimpleExcelReader;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;

class ReportDataImport implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public string $path, public int $chunkSize = 10)
    {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        ReportService::handleImport(
            fullPath: Storage::disk('local')->path($this->path), 
            chunkSize: $this->chunkSize
        );
    }
}
