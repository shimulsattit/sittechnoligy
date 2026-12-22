<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends AdminController
{
    /** Keys the admin is allowed to change. */
    private array $allowedKeys = [
        'institute_name', 'tagline', 'phone', 'phone2', 'email', 'address',
        'facebook', 'primary_color', 'govt_reg_no', 'hero_title', 'hero_subtitle',
        'about_text', 'director_name', 'director_message',
        'admission_open', 'footer_text', 'popup_enabled',
        'developed_by_name', 'developed_by_url',
    ];

    public function index()
    {
        return response()->json(['data' => Setting::allCached()]);
    }

    public function update(Request $request)
    {
        $values = [];
        foreach ($this->allowedKeys as $key) {
            if ($request->has($key)) {
                $values[$key] = $request->input($key);
            }
        }

        // Never let the institute name be blanked/corrupted (e.g. saved as '').
        if (array_key_exists('institute_name', $values)
            && ! preg_match('/[\p{L}\p{N}]{2,}/u', (string) $values['institute_name'])) {
            unset($values['institute_name']);
        }

        if ($request->hasFile('logo')) {
            $request->validate(['logo' => ['image', 'max:2048']]);
            $old = Setting::allCached()['logo'] ?? null;
            $values['logo'] = $this->uploadImage($request->file('logo'), 'logo');
            $this->deleteUploadedFile($old);
        }

        if ($request->hasFile('hero_bg_image')) {
            $request->validate(['hero_bg_image' => ['image', 'max:4096']]);
            $old = Setting::allCached()['hero_bg_image'] ?? null;
            $values['hero_bg_image'] = $this->uploadImage($request->file('hero_bg_image'), 'hero');
            $this->deleteUploadedFile($old);
        } elseif ($request->boolean('hero_bg_image_remove')) {
            $old = Setting::allCached()['hero_bg_image'] ?? null;
            $values['hero_bg_image'] = '';
            $this->deleteUploadedFile($old);
        }

        if ($request->hasFile('director_photo')) {
            $request->validate(['director_photo' => ['image', 'max:4096']]);
            $old = Setting::allCached()['director_photo'] ?? null;
            $values['director_photo'] = $this->uploadImage($request->file('director_photo'), 'director');
            $this->deleteUploadedFile($old);
        } elseif ($request->boolean('director_photo_remove')) {
            $old = Setting::allCached()['director_photo'] ?? null;
            $values['director_photo'] = '';
            $this->deleteUploadedFile($old);
        }

        if ($request->hasFile('popup_banner_image')) {
            $request->validate(['popup_banner_image' => ['image', 'max:4096']]);
            $old = Setting::allCached()['popup_banner_image'] ?? null;
            $values['popup_banner_image'] = $this->uploadImage($request->file('popup_banner_image'), 'popup');
            $this->deleteUploadedFile($old);
        } elseif ($request->boolean('popup_banner_image_remove')) {
            $old = Setting::allCached()['popup_banner_image'] ?? null;
            $values['popup_banner_image'] = '';
            $this->deleteUploadedFile($old);
        }

        Setting::setMany($values);
        $this->clearPublicCache();

        return response()->json([
            'message' => 'Settings saved.',
            'data' => Setting::allCached(),
        ]);
    }
}
