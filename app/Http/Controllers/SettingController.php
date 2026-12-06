<?php

namespace App\Http\Controllers;

use App\Http\Requests\Setting\UpdateSettingsRequest;
use App\Models\BusinessSetting;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(): View
    {
        return view('settings.index', [
            'settings' => BusinessSetting::allAsArray(),
        ]);
    }

    public function update(UpdateSettingsRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $logo = $data['gym_logo'] ?? null;

        unset($data['logo']);

        if ($request->hasFile('logo')) {
            $currentLogo = BusinessSetting::get('gym_logo');

            if ($currentLogo && ! Str::startsWith($currentLogo, ['http://', 'https://'])) {
                Storage::disk('public')->delete($currentLogo);
            }

            $logo = $request->file('logo')->store('branding', 'public');
        }

        $data['gym_logo'] = $logo;

        $groups = [
            'gym_name' => ['string', 'branding'],
            'gym_email' => ['string', 'general'],
            'gym_phone' => ['string', 'general'],
            'gym_address' => ['string', 'general'],
            'gym_about' => ['string', 'general'],
            'gym_logo' => ['string', 'branding'],
            'currency_code' => ['string', 'financial'],
            'currency_symbol' => ['string', 'financial'],
            'tax_percentage' => ['number', 'financial'],
            'invoice_prefix' => ['string', 'financial'],
            'opening_time' => ['string', 'operations'],
            'closing_time' => ['string', 'operations'],
            'facebook_url' => ['string', 'social'],
            'instagram_url' => ['string', 'social'],
        ];

        DB::transaction(function () use ($data, $groups) {
            foreach ($groups as $key => [$type, $group]) {
                BusinessSetting::set($key, $data[$key] ?? null, $type, $group);
            }
        });

        ActivityLogger::log('settings.updated', null, 'Updated business settings');

        return redirect()->route('settings.index')->with('status', 'Settings updated successfully.');
    }
}
