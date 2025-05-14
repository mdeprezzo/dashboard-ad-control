<?php

namespace App\Http\Controllers;

use App\Models\ReportItem;
use App\Models\ReportReminderEmail;
use Inertia\Inertia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class PaymentController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {   
        $reportReminderEmail = null;

        if ($hashId = $request->get('hash')) {
            $hashId = Crypt::decryptString($request->get('hash'));
            $reportReminderEmail = ReportReminderEmail::find($hashId);
        }
        
        return Inertia::render('Payment/Show', [
            'reportItem' => $reportReminderEmail?->reportItem ?? new ReportItem,
            'reportReminderEmail' => $reportReminderEmail?->load('template') ?? new ReportReminderEmail,
        ]);
    }
}
