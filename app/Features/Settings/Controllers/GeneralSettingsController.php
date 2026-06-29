<?php

namespace App\Features\Settings\Controllers;

use App\Features\Settings\Requests\UpdateGeneralSettingsRequest;
use App\Features\Settings\Services\SettingService;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class GeneralSettingsController extends Controller
{
    public function __construct(private SettingService $settingService) {}

    public function index(): Response
    {
        $settings = array_merge(
            $this->settingService->getGroup('general'),
            $this->settingService->getGroup('design')
        );

        return Inertia::render('Settings/Pages/Index', [
            'settings' => $settings
        ]);
    }

    public function update(UpdateGeneralSettingsRequest $request): RedirectResponse
    {
        $this->settingService->updateSettings($request->validated());

        return redirect()->back()->with('success', __('site.activity.update') . ' ' . __('site.activity.settings'));
    }
}
