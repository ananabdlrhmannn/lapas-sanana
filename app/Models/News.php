<?php

namespace App\Models;

use App\Support\HtmlSanitizer;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class News extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'slug', 'category_id', 'thumbnail', 'excerpt', 'content',
        'is_published', 'is_featured', 'published_at', 'views', 'user_id',
        'legacy_source', 'legacy_id', 'created_at', 'updated_at',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'is_published' => 'boolean',
        'is_featured' => 'boolean',
    ];

    public function getRouteKeyName(): string
    {
        return 'id';
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopePublished(Builder $q): Builder
    {
        return $q->where('is_published', true)
            ->where(fn ($w) => $w->whereNull('published_at')->orWhere('published_at', '<=', now()));
    }

    public function scopeLatestPublished(Builder $q): Builder
    {
        return $q->orderByDesc('published_at')->orderByDesc('id');
    }

    public static function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'berita';
        $base = Str::limit($base, 180, '');
        $slug = $base;
        $i = 2;
        while (static::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }

    public function getThumbnailUrlAttribute(): string
    {
        return media_url($this->thumbnail) ?? asset('assets/img/placeholder-news.jpg');
    }

    public function getSummaryAttribute(): string
    {
        $text = $this->excerpt ?: HtmlSanitizer::toText($this->content);

        return Str::limit($text, 180);
    }

    public function getSafeContentAttribute(): string
    {
        return HtmlSanitizer::clean($this->content);
    }

    public function getUrlAttribute(): string
    {
        return route('news.show', $this->slug);
    }
}
