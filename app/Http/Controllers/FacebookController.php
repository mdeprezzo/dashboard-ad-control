<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Illuminate\Http\Request;
use App\Events\FacebookLogin;
use App\Services\SettingService;
use App\Settings\FacebookSettings;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\Settings\FacebookSettingsRequest;

class FacebookController extends Controller
{
    /**
     * Display the specified resource.
     */
    public function show(FacebookSettings $settings)
    {
        return Inertia::render('Settings/Facebook/Show', [
            'settings' => $settings
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(FacebookSettingsRequest $request, FacebookSettings $settings)
    {
        SettingService::storeFacebookLogin(settings: $settings, data: $request->validated());

        event(new FacebookLogin(settings: $settings));

        return back();
    }
}
