<?php

namespace App\Services;

use App\Models\Report;
use App\Models\Seller;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use App\Jobs\ReportDataImport;
use Illuminate\Http\UploadedFile;
use App\Enums\CompliantStatusEnum;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Process\Process;

class ReportService
{
    public static function import(UploadedFile $file): void
    {
        ini_set('upload_max_size', '1024M');
        ini_set('post_max_size', '1024M');
        ini_set('max_execution_time', '3000');

        $path = $file->storeAs(
            path: 'report', 
            name: Str::uuid().'.'.$file->getClientOriginalExtension()
        );

        ReportDataImport::dispatch(path: $path);
    }

    public static function save(array $items = []): void
    {   
        $data = [];
        $fillable = (new Report())->getFillable();

        foreach ($items as $item) {
            $seller = Seller::firstOrCreate(
                ['name' => Arr::get($item, 'seller') ?? '---'],
                ['url' => Arr::get($item, 'seller_url') ?? '---', 'country' => Arr::get($item, 'seller_country')]
            );

            $data[] = [
                ...Arr::only($item, $fillable),
                'seller_id' => $seller->id,
                'created_at' => now(),
                'updated_at' => now(),
                'status' => static::checkMarketplaceAdUrl(url: $item['listing_url']),
            ];
        }

        Report::query()->insert($data);
    }

    public static function checkMarketplaceAdUrl(string $url): string
    {
        $process = new Process([
            'node',
            config('services.facebook.check_marketplace_ad_filepath'),
            $url
        ]);
        
        $process->run();
    
        $stdout = trim($process->getOutput());
        $stderr = trim($process->getErrorOutput());

        $result = trim($process->getOutput()) === 'true';         

        return match ($result) {
            false => CompliantStatusEnum::REMOVED->value,
            default => CompliantStatusEnum::ACTIVE->value
        };
    }
}