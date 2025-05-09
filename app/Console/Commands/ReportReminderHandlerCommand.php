<?php

namespace App\Console\Commands;

use App\Models\ReportItem;
use Illuminate\Console\Command;
use App\Enums\CompliantStatusEnum;
use App\Jobs\ReportReminderHandler;
use App\Enums\ReportReminderEmailStatusEnum;

class ReportReminderHandlerCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:report-reminder-handler-command';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        ReportItem::where('status', CompliantStatusEnum::ACTIVE->value)
            ->with('reminders', fn ($q) => $q->where('status', ReportReminderEmailStatusEnum::PENDING->value))
            ->chunk(10, fn ($reports) => ReportReminderHandler::dispatch($reports));

        ReportItem::whereHas('reminders', fn ($q) => $q->whereIn('status', [
            CompliantStatusEnum::PENDING,
            CompliantStatusEnum::EXPIRED,
            CompliantStatusEnum::ACTIVE,
        ]))
        ->with('reminders', fn ($q) => $q->whereIn('status', [
            CompliantStatusEnum::PENDING,
            CompliantStatusEnum::EXPIRED,
            CompliantStatusEnum::ACTIVE,
        ]))
        ->chunk(10, fn ($reports) => ReportReminderHandler::dispatch($reports));            
    }
}
