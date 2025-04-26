<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use App\Models\Report;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Jobs\ReportDataImport;
use App\Services\ReportService;
use Spatie\SimpleExcel\SimpleExcelReader;
use App\Http\Requests\Report\ImportRequest;

class ReportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $reports = Report::paginate(20)->withQueryString();

        return Inertia::render('Dashboard', [
            'reports' => $reports
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ImportRequest $request)
    {
        ReportService::import(file: $request->file('file'));

        return back();
    }

    /**
     * Display the specified resource.
     */
    public function show(Report $report)
    {
        $reportItems = $report->items()->with('seller')->paginate(20)->withQueryString();
        
        return Inertia::render('Reports/Show', [
            'report' => $report,
            'reportItems' => $reportItems,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Report $report)
    {
        $report->delete();

        return back();
    }
}
