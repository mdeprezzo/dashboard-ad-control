<?php

namespace App\Services;

use Exception;
use App\Models\Report;
use App\Models\Seller;
use App\Models\ReportItem;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use App\Enums\PlatformsEnum;
use App\Events\ContactSeller;
use App\Jobs\ReportDataStore;
use App\Jobs\ReportDataImport;
use Illuminate\Http\UploadedFile;
use App\Enums\CompliantStatusEnum;
use App\Models\ReportReminderEmail;
use Illuminate\Support\Facades\Log;
use App\Models\ReminderEmailTemplate;
use Illuminate\Support\Facades\Crypt;
use Symfony\Component\Process\Process;
use App\Enums\ReportImportStatusesEnum;
use Spatie\SimpleExcel\SimpleExcelReader;
use App\Enums\ReportReminderEmailStatusEnum;
use Symfony\Component\Process\Exception\ProcessFailedException;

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

    public static function handleImport(string $fullPath, int $chunkSize = 10)
    {

        $report = Report::create([
            'code' => __('RPT-UNDERARMOR_:date', ['date' => now()->format('d-m-Y')]),
            'status' => ReportImportStatusesEnum::PENDING
        ]);

        SimpleExcelReader::create(file: $fullPath)
            ->headersToSnakeCase()
            ->getRows()
            ->filter(function(array $row) {
                return 
                    Str::lower($row['complaint_status']) !== CompliantStatusEnum::REMOVED->value &&
                    Str::lower($row['platform']) == PlatformsEnum::FACEBOOK->value;
            })
            ->reduce(function($chunks, $row) use ($chunkSize, $report) {
                // Aggiungi la riga al chunk corrente
                $chunks[] = $row;
        
                // Se il chunk ha raggiunto la dimensione desiderata, esegui l'azione (ad esempio, dispatch del job)
                if (count($chunks) >= $chunkSize) {
                    // Dispatch del job per il chunk
                    ReportDataStore::dispatch(report: $report, items: $chunks);
        
                    // Resetta il chunk per iniziarne uno nuovo
                    $chunks = [];
                }
        
                return $chunks;
            }, []); // Inizializza il chunk vuoto        
    }

    public static function saveItems(Report $report, array $items = []): void
    {   
        $data = [];
        $fillable = (new ReportItem())->getFillable();

        foreach ($items as $item) {
            $seller = Seller::firstOrCreate(
                ['name' => Arr::get($item, 'seller') ?? '---'],
                ['url' => Arr::get($item, 'seller_url') ?? '---', 'country' => Arr::get($item, 'seller_country')]
            );

            $data[] = [
                ...Arr::only($item, $fillable),
                'seller_id' => $seller->id,
                'report_id' => $report->id,
                'created_at' => now(),
                'updated_at' => now(),
                'status' => static::checkMarketplaceAdUrl(url: $item['listing_url']),
            ];
        }

        ReportItem::query()->insert($data);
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
    
    public static function handleReminders(ReportItem $reportItem): void
    {
        $templates = ReminderEmailTemplate::orderBy('order')->get();
        $reminders = $reportItem->reminders;

        if (! $reminders->count()) {
            $reportItem->update([
                'status' => ReportReminderEmailStatusEnum::PENDING,
            ]);

            $reminder = $reportItem->reminders()->save(new ReportReminderEmail([
                'reminder_email_template_id' => $templates->first()->id,
                'status' => ReportReminderEmailStatusEnum::PENDING,
                'body' => $templates->first()->body,
                'subject' => trans_choice('messages.reminders.subject', 1)
            ]));

            //event(new ContactSeller(reportItem: $reportItem, reportReminderEmail: $reminder));
        } elseif ($reminders->count() < config('under-armor.reminder.max_attempt')) {
            $reminder = $reminders->last();

            $status = match ($reminder->expired_at->isPast() && $reminder->status === ReportReminderEmailStatusEnum::PENDING) {
                true => ReportReminderEmailStatusEnum::EXPIRED,
                default => $reminder->status
            };

            $reminder->update([
                'status' => $status
            ]);

            $reportItem->update([
                'status' => $status
            ]);            

            if ($status === ReportReminderEmailStatusEnum::EXPIRED) {
                $nextReminderTemplate = $templates->firstWhere('order', $reminder->order + 1);
                if (!$nextReminderTemplate) {
                    $nextReminderTemplate = $templates->first();
                }

                if ($nextReminderTemplate) {
                    $reminder = $reportItem->reminders()->save(new ReportReminderEmail([
                        'reminder_email_template_id' => $nextReminderTemplate->id,
                        'status' => ReportReminderEmailStatusEnum::PENDING,
                        'body' => $nextReminderTemplate->body,
                        'subject' => trans_choice('messages.reminders.subject', $reportItem->reminders->count())
                    ]));

                    //event(new ContactSeller(reportItem: $reportItem, reportReminderEmail: $reminder));
                }
            }        
        }
    }

    public static function getData(Report $report)
    {
        return [
            'statuses' => CompliantStatusEnum::cases(),
            'categories' => $report->items()
                ->select('product_detailed_category_model')
                ->groupBy('product_detailed_category_model')
                ->orderBy('product_detailed_category_model')
                ->get()
                ->pluck('product_detailed_category_model'),
            'years' => $report->items()->select('fiscal_year')->groupBy('fiscal_year')->get()->pluck('fiscal_year'),
        ];
    }

    public static function contactSeller(ReportReminderEmail $reportReminderEmail): void
    {
        $reportItem = $reportReminderEmail->reportItem;

        $url = $reportItem->listing_url;
        $message = static::renderMessage(reportItem: $reportItem, reportReminderEmail: $reportReminderEmail);
        
        $process = new Process([
            'node',
            config('services.facebook.messenger_filepath'),
            $url,
            $message,
        ]);
        
        $process->setTimeout(30); // opzionale
        
        try {
            $process->mustRun();
        
            Log::info('✅ Messaggio inviato con successo', [
                'url' => $url,
                'output' => $process->getOutput(),
            ]);
        } catch (ProcessFailedException $e) {
            Log::error('❌ Errore nell\'invio del messaggio', [
                'url' => $url,
                'error' => $e->getMessage(),
                'stderr' => $process->getErrorOutput(),
            ]);
        }
    }
    
    public static function renderMessage(ReportItem $reportItem, ReportReminderEmail $reportReminderEmail)
    {
        $hashed = Crypt::encryptString($reportReminderEmail->id);
        $url = route('payment', ['hash' => $hashed]);

        return str_replace(
            ['{{subject}}', '{{seller_name}}', '{{url}}'],
            [$reportReminderEmail->subject, $reportItem->seller->name, '<a href="'.$url.'">'.$url.'</a>'],
            $reportReminderEmail->body
        );        
    }    
}