<?php

namespace App\Models;

use App\Support\HtmlSanitizer;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    public const GROUPS = [
        'informasi-publik' => 'Informasi Publik',
        'tentang-kami' => 'Tentang Kami',
        'layanan' => 'Layanan',
        'none' => 'Tidak tampil di menu',
    ];

    protected $fillable = ['title', 'slug', 'menu_group', 'content', 'attachment', 'external_url', 'sort_order', 'is_published'];

    protected $casts = ['is_published' => 'boolean'];

    public function getSafeContentAttribute(): string
    {
        return HtmlSanitizer::clean($this->content);
    }

    public function getAttachmentUrlAttribute(): ?string
    {
        return media_url($this->attachment);
    }

    public function getUrlAttribute(): string
    {
        return $this->external_url ?: route('pages.show', $this->slug);
    }
}
