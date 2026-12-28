<?php

namespace App\Http\Controllers\Admin\Settings;

use App\Actions\Social\UpdateSocialSettingsAction;
use App\Enums\Socials\SocialLoginStyle;
use App\Http\Controllers\Controller;
use App\Http\Requests\App\Social\SocialSettingRequest;
use App\Models\Setting;
use App\Services\SocialService;

class SocialSettingController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:social.view')->only('edit');
        $this->middleware('permission:social.update')->only('update');
    }

    public function edit()
    {
        $settings = Setting::query()->pluck('value', 'key')->all();

        return view('admin.settings.social', [
            'settings' => $settings,
            'providers' => SocialService::getProviders(),
            'providerMeta' => SocialService::providerMeta(),
            'styles' => SocialLoginStyle::options(),
        ]);
    }

    public function update(SocialSettingRequest $request, UpdateSocialSettingsAction $action)
    {
        $action->execute($request->validated());

        toastr()->success('Social login settings updated successfully', ['timeOut' => 1000]);

        return redirect()->back();
    }
}
