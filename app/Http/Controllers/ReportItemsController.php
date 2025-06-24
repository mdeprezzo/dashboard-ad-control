<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use App\Models\Report;
use App\Models\ReportItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class ReportItemsController extends Controller
{
    /**
     * Display the specified resource.
     */
    public function show(Report $report, ReportItem $reportItem)
    {
        $reportReminderEmail = $reportItem->reminders->first();

        $hashed = Crypt::encryptString($reportReminderEmail->id);

        return Inertia::render('Reports/ReportItems/Show', [
            'reminders' => $reportItem->reminders()->with('template')->get(),
            'reportItem' => $reportItem->load('seller'),
            'report' => $report,
            'paymentUrl' => $reportReminderEmail ? route('payment', ['hash' => $hashed]) : null,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ReportItem $reportItem)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ReportItem $reportItem)
    {
        //
    }
}
