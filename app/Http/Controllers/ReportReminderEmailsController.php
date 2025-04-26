<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;
use App\Models\ReportReminderEmail;
use App\Services\ReportService;

class ReportReminderEmailsController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Report $report)
    {
        ReportService::handleReminders(report: $report);

        return back();
    }

    /**
     * Display the specified resource.
     */
    public function show(ReportReminderEmail $reportReminderEmail)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ReportReminderEmail $reportReminderEmail)
    {
        //
    }
}
