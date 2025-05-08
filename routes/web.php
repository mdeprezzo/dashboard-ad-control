<?php

use Inertia\Inertia;
use App\Models\ReportItem;
use App\Services\ReportService;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\SellersController;
use App\Http\Controllers\WebhookController;
use App\Http\Controllers\FacebookController;
use App\Http\Controllers\ReportItemsController;
use App\Http\Controllers\StripeSettingsController;
use App\Http\Controllers\ReportReminderEmailsController;
use Symfony\Component\HttpKernel\Exception\HttpException;
use App\Http\Controllers\ReminderEmailTemplatesController;

Route::get('test', function () {
    $reportItem = ReportItem::whereHas('reminders')->first();
    $reportReminderEmail = $reportItem->reminders->last();

    return ReportService::renderMessage(reportItem: $reportItem, reportReminderEmail: $reportReminderEmail);
});

Route::get('payment', PaymentController::class)->name('payment');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/', [ReportController::class, 'index'])->name('dashboard');    

    Route::resource('reports.report-items', ReportItemsController::class)->except(['index', 'create', 'edit']);

    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('{report}', [ReportController::class, 'show'])->name('show');
        Route::get('{report}/get-data', [ReportController::class, 'getData'])->name('get-data');
        Route::post('import', [ReportController::class, 'store'])->name('import');
        Route::delete('{report}', [ReportController::class, 'destroy'])->name('destroy');

        Route::prefix('{report}/reminders')->name('report-reminders.')->group(function () {
            Route::post('/', [ReportReminderEmailsController::class, 'store'])->name('store');
        });
    });
    
    Route::put('reminder-email-templates/order-update', [ReminderEmailTemplatesController::class, 'updateOrder'])->name('reminder-email-templates.order-update');
    Route::resource('reminder-email-templates', ReminderEmailTemplatesController::class)->except('show');

    Route::get('sellers/select-items', [SellersController::class, 'selectItems'])->name('sellers.select-items');
    Route::resource('sellers', SellersController::class)->except(['create', 'edit']);

    Route::prefix('settings')->name('settings.')->group(function () {
        Route::prefix('facebook')->name('facebook.')->group(function () {
            Route::get('/', [FacebookController::class, 'show'])->name('show');
            Route::put('/', [FacebookController::class, 'update'])->name('update');
        });

        Route::prefix('stripe')->name('stripe.')->group(function () {
            Route::get('/', [StripeSettingsController::class, 'show'])->name('show');
            Route::put('/', [StripeSettingsController::class, 'update'])->name('update');
        });
    });
});

Route::match(['get', 'post'], '/webhook', WebhookController::class);

Route::get('send', function () {
    $file = Storage::temporaryUrl(
        'sample.pdf', now()->addMinutes(5)
    );

    $response = Http::post("https://graph.facebook.com/v22.0/me/messages", [
        'recipient' => ['id' => "28914872514795120"],
        'message' => [
            "attachment" => [
                "type" => "file",
                "payload" => [
                    "url" => "https://components2.gazzettaobjects.it/rcs_gaz_gazzetta-layout/v2/gazzetta-common/assets/img/ext/logos/logo-gazzetta-tutto-il-rosa.svg?v=6a69360c86d43dc2c580758291610ad6"
                ]
            ]
        ],
        'messaging_type' => 'RESPONSE',
        'access_token' => env('FB_PAGE_ACCESS_TOKEN'),
    ]);

    if ($response->successful()) {
        return $response->json();
    }

    $body = json_decode($response->getBody(), false, 512, JSON_BIGINT_AS_STRING);
    dd($body);
    if (isset($body->error) || ! $response->successful()) {
        throw new HttpException(
            statusCode: $response->getStatusCode(),
            message: $body->message ?? $body->error ?? $response->getReasonPhrase(),
        );
    }
});

require __DIR__.'/auth.php';
