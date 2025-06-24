<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\SellersController;
use App\Http\Controllers\FacebookController;
use App\Http\Controllers\ReportItemsController;
use App\Http\Controllers\StripePaymentController;
use App\Http\Controllers\StripeSettingsController;
use App\Http\Controllers\ReportReminderEmailsController;
use App\Http\Controllers\ReminderEmailTemplatesController;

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

require __DIR__.'/auth.php';
