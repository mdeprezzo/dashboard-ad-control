<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StripePaymentController;

Route::prefix('api')->name('api.')->group(function () {
    Route::post('payment', StripePaymentController::class)->name('payment.create');
});