<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->pluck('value', 'key');

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $rules = array_fill_keys(array_keys(config('bimba.profile')), 'nullable|string|max:5000');
        $rules['institution_name'] = 'required|string|max:255';
        $rules['institution_email'] = 'required|email|max:255';
        $rules['institution_whatsapp'] = ['nullable', 'string', 'regex:/^(?:\+?62|0)[0-9]{8,13}$/'];
        foreach (['social_instagram', 'social_tiktok', 'social_facebook'] as $key) {
            $rules[$key] = 'nullable|url:http,https|max:500';
        }
        $rules['announcement_active'] = 'required|boolean';
        $inputs = $request->validate($rules);

        foreach ($inputs as $key => $value) {
            Setting::set($key, (string) $value);
        }

        return back()->with('success', 'Pengaturan sistem dan profil lembaga berhasil diperbarui.');
    }
}
