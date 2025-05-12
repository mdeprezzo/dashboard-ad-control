<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Illuminate\Http\Request;
use App\Models\ReminderEmailTemplate;
use Illuminate\Support\Facades\Redirect;
use App\Services\ReminderEmailTemplateService;
use App\Http\Requests\ReminderEmailTemplates\ReminderEmailTemplateRequest;
use App\Http\Resources\ReminderEmailTemplates\ReminderEmailTemplateResource;

class ReminderEmailTemplatesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $reminderEmailTemplates = ReminderEmailTemplate::orderBy('order')->paginate(20)->withQueryString();

        return Inertia::render('ReminderEmailTemplates/Index', [
            'reminderEmailTemplates' => $reminderEmailTemplates
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('ReminderEmailTemplates/Edit', [
            'reminderEmailTemplate' => (new ReminderEmailTemplateResource(new ReminderEmailTemplate))->withoutWrapping()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ReminderEmailTemplateRequest $request)
    {
        ReminderEmailTemplate::create($request->validated());

        return Redirect::route('reminder-email-templates.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ReminderEmailTemplate $reminderEmailTemplate)
    {
        return Inertia::render('ReminderEmailTemplates/Edit', [
            'reminderEmailTemplate' => new ReminderEmailTemplateResource($reminderEmailTemplate)
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ReminderEmailTemplateRequest $request, ReminderEmailTemplate $reminderEmailTemplate)
    {
        $reminderEmailTemplate->update($request->validated());

        return Redirect::route('reminder-email-templates.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ReminderEmailTemplate $reminderEmailTemplate)
    {
        $reminderEmailTemplate->delete();

        return Redirect::route('reminder-email-templates.index');
    }

    /**
     * Update the specified resource in storage.
     */    
    public function updateOrder(Request $request)
    {
        ReminderEmailTemplateService::updateOrder($request->all());

        return Redirect::route('reminder-email-templates.index');
    }
}
