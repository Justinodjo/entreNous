<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SettingsRequest;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class SettingController extends Controller
{
    /** Clés modifiables depuis l'administration. */
    public const KEYS = [
        'season_label', 'cancellation_days', 'service_fee_fcfa',
        'contact_phone', 'contact_email', 'contact_address', 'contact_location',
        'social_linkedin', 'social_instagram', 'social_facebook', 'social_whatsapp', 'testimonials_enabled',
    ];

    public function edit(): View
    {
        Gate::authorize('manage-settings');

        $values = [];
        foreach (self::KEYS as $key) {
            $values[$key] = Setting::get($key);
        }

        return view('admin.settings', ['values' => $values]);
    }

    public function update(SettingsRequest $request): RedirectResponse
    {
        Gate::authorize('manage-settings');

        foreach (self::KEYS as $key) {
            Setting::put($key, $request->input($key));
        }

        return back()->with('status', 'Paramètres enregistrés.');
    }
}