<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function edit()
    {
        return view('admin.settings', ['s' => Setting::allCached()]);
    }

    public function update(Request $request)
    {
        $rules = collect(Setting::DEFAULTS)->keys()->mapWithKeys(fn ($k) => [$k => 'nullable|string|max:2000'])->all();
        $rules['email'] = 'nullable|email|max:150';
        foreach (['instagram', 'facebook', 'twitter', 'tiktok', 'youtube'] as $k) {
            $rules[$k] = 'nullable|url|max:255';
        }
        $data = $request->validate($rules);

        // Peta: terima kode <iframe> utuh dari Google Maps, ambil src-nya saja.
        if (! empty($data['map_embed']) && preg_match('/src="([^"]+)"/', $data['map_embed'], $m)) {
            $data['map_embed'] = html_entity_decode($m[1]);
        }
        if (! empty($data['map_embed']) && ! preg_match('#^https://(www\.)?google\.[a-z.]+/maps#', $data['map_embed'])) {
            return back()->withErrors(['map_embed' => 'Gunakan link embed dari Google Maps.'])->withInput();
        }

        Setting::put($data);

        return back()->with('success', 'Pengaturan disimpan.');
    }
}
