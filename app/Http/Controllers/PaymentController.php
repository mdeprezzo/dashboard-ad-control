<?php

namespace App\Http\Controllers;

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
        $hashId = Crypt::decryptString($request->get('hash'));
        $reportReminderEmail = ReportReminderEmail::find($hashId);
        
        return Inertia::render('Payment/Show', [
            'reportItem' => $reportReminderEmail->reportItem,
            'reportReminderEmail' => $reportReminderEmail->load('template'),
        ]);
    }
}
