<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use App\Models\Report;
use App\Models\ReportItem;
use Illuminate\Http\Request;

class ReportItemsController extends Controller
{
    /**
     * Display the specified resource.
     */
    public function show(Report $report, ReportItem $reportItem)
    {
        return Inertia::render('Reports/ReportItems/Show', [
            'reminders' => $reportItem->reminders()->with('template')->get(),
            'reportItem' => $reportItem->load('seller'),
            'report' => $report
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
