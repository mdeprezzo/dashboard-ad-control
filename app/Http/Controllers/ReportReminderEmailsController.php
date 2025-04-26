<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\ReportItem;
use Illuminate\Http\Request;
use App\Models\ReportReminderEmail;
use App\Services\ReportService;

class ReportReminderEmailsController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(ReportItem $reportItem)
    {
        ReportService::handleReminders(reportItem: $reportItem);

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
