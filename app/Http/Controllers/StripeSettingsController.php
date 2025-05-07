<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Illuminate\Http\Request;
use App\Services\SettingService;
use App\Settings\StripeSettings;
use App\Http\Requests\Stripe\StripeSettingsRequest;

class StripeSettingsController extends Controller
{
    /**
     * Display the specified resource.
     */
    public function show(StripeSettings $settings)
    {
        return Inertia::render('Settings/Stripe/Show', [
            'settings' => $settings
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StripeSettingsRequest $request, StripeSettings $settings)
    {
        SettingService::storeStripeKeys(settings: $settings, data: $request->validated());

        return back();
    }
}
