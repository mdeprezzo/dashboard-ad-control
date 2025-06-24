<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use App\Models\ReportItem;
use Illuminate\Http\Request;
use App\Settings\StripeSettings;
use App\Models\ReportReminderEmail;
use Illuminate\Support\Facades\Crypt;

class PaymentController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, StripeSettings $settings)
    {   
        $reportReminderEmail = null;

        if ($hashId = $request->get('hash')) {
            $hashId = Crypt::decryptString($request->get('hash'));
            $reportReminderEmail = ReportReminderEmail::find($hashId);
        }
        
        return Inertia::render('Payment/Show', [
            'reportItem' => $reportReminderEmail?->reportItem ?? new ReportItem,
            'reportReminderEmail' => $reportReminderEmail?->load('template') ?? new ReportReminderEmail,
            'settings' => $settings,
        ]);
    }
}
