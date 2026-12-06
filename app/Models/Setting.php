<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class Setting extends Model
{
    protected $primaryKey = 'key';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = ['key', 'value'];

    public const DEFAULTS = [
        'site_name' => 'Lapas Kelas IIB Sanana',
        'site_full_name' => 'Lembaga Pemasyarakatan Kelas IIB Sanana',
        'site_tagline' => 'Kantor Wilayah Direktorat Jenderal Pemasyarakatan Maluku Utara',
        'site_description' => 'Mewujudkan Pemasyarakatan yang PRIMA dan Berakhlak melalui pelayanan publik yang profesional, transparan, dan akuntabel di Lembaga Pemasyarakatan Kelas IIB Sanana, Kabupaten Kepulauan Sula.',
        'address' => 'Jln. Fogi, Kec. Sanana, Kabupaten Kepulauan Sula, Maluku Utara',
        'phone' => '(0921) 423456',
        'whatsapp' => '',
        'email' => 'lapassanana@gmail.com',
        'service_hours' => 'Senin - Jumat, 08.00 - 12.00 WIT',
        'map_embed' => 'https://www.google.com/maps?q=Lapas+Sanana+Kepulauan+Sula&output=embed',
        'instagram' => 'https://www.instagram.com/lapas_sanana2b',
        'facebook' => '',
        'twitter' => '',
        'tiktok' => '',
        'youtube' => '',
        'news_title' => 'Berita Lapas',
        'news_subtitle' => 'Informasi dan kegiatan terkini Lembaga Pemasyarakatan Kelas IIB Sanana',
        'gallery_subtitle' => 'Dokumentasi kegiatan dan momen penting Lapas Kelas IIB Sanana sebagai wujud transparansi dan akuntabilitas kinerja.',
        'video_subtitle' => 'Dokumentasi kegiatan dan momen penting sebagai bentuk transparansi dan akuntabilitas kinerja.',
    ];

    public static function allCached(): array
    {
        return Cache::rememberForever('site_settings', function () {
            try {
                if (! Schema::hasTable('settings')) {
                    return self::DEFAULTS;
                }

                return array_merge(self::DEFAULTS, static::pluck('value', 'key')->filter(fn ($v) => $v !== null)->all());
            } catch (\Throwable) {
                return self::DEFAULTS;
            }
        });
    }

    public static function put(array $values): void
    {
        foreach ($values as $key => $value) {
            static::updateOrCreate(['key' => $key], ['value' => $value]);
        }
        Cache::forget('site_settings');
    }
}
