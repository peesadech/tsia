<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SiteSettingRequest;
use App\Models\SiteSetting;
use App\Models\SocialLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SiteSettingController extends Controller
{
    public function edit(): View
    {
        $settings = SiteSetting::get();
        $socialLinks = SocialLink::ordered()->get();

        return view('admin.settings.edit', compact('settings', 'socialLinks'));
    }

    public function update(SiteSettingRequest $request): RedirectResponse
    {
        $settings = SiteSetting::get();
        $data = $request->validated();

        if ($request->hasFile('logo')) {
            if ($settings->logo) {
                Storage::disk('public')->delete($settings->logo);
            }
            $data['logo'] = Storage::disk('public')->put('settings', $request->file('logo'));
        }

        if ($request->hasFile('favicon')) {
            if ($settings->favicon) {
                Storage::disk('public')->delete($settings->favicon);
            }
            $data['favicon'] = Storage::disk('public')->put('settings', $request->file('favicon'));
        }

        $data['show_member_directory'] = $request->boolean('show_member_directory');
        $data['show_member_login'] = $request->boolean('show_member_login');
        $data['show_member_register'] = $request->boolean('show_member_register');

        $settings->update($data);

        return redirect()
            ->route('admin.settings.edit')
            ->with('success', 'Site settings updated successfully.');
    }
}
