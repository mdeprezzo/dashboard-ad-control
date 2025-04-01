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
        $chunkSize = $this->chunkSize;
        $fullPath = Storage::disk('local')->path($this->path);

        SimpleExcelReader::create(file: $fullPath)
            ->headersToSnakeCase()
            ->getRows()
            ->filter(function(array $row) {
                return 
                    Str::lower($row['complaint_status']) !== CompliantStatusEnum::REMOVED->value &&
                    Str::lower($row['platform']) == PlatformsEnum::FACEBOOK->value;
            })
            ->reduce(function($chunks, $row) use ($chunkSize) {
                // Aggiungi la riga al chunk corrente
                $chunks[] = $row;
        
                // Se il chunk ha raggiunto la dimensione desiderata, esegui l'azione (ad esempio, dispatch del job)
                if (count($chunks) >= $chunkSize) {
                    // Dispatch del job per il chunk
                    ReportDataStore::dispatch(items: $chunks);
        
                    // Resetta il chunk per iniziarne uno nuovo
                    $chunks = [];
                }
        
                return $chunks;
            }, []); // Inizializza il chunk vuoto
    }
}
