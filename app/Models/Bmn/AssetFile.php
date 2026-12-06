<?php

namespace App\Models\Bmn;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssetFile extends Model
{
    protected $fillable = ['asset_id', 'kind', 'title', 'path', 'mime', 'size'];

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    public function getUrlAttribute(): string
    {
        return route('assets.file', $this);
    }
}
