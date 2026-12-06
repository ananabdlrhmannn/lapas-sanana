<?php

use App\Models\Setting;
use Illuminate\Support\Str;

if (! function_exists('setting')) {
    function setting(string $key, ?string $default = null): ?string
    {
        $all = Setting::allCached();

        return isset($all[$key]) && $all[$key] !== '' ? $all[$key] : $default;
    }
}

if (! function_exists('media_url')) {
    /** URL publik untuk file yang diunggah (path relatif di disk "public", atau URL penuh). */
    function media_url(?string $path): ?string
    {
        if (! $path) {
            return null;
        }
        if (Str::startsWith($path, ['http://', 'https://', '//'])) {
            return $path;
        }
        $path = ltrim(Str::after($path, 'storage/'), '/');

        // asset() mengikuti domain yang sedang diakses, sehingga tetap benar walau APP_URL keliru.
        return asset('storage/'.str_replace('%2F', '/', rawurlencode($path)));
    }
}

if (! function_exists('tanggal_id')) {
    function tanggal_id($date, string $format = 'd F Y'): string
    {
        if (! $date) {
            return '';
        }

        return \Illuminate\Support\Carbon::parse($date)->locale('id')->translatedFormat($format);
    }
}
