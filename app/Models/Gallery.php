<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    protected $fillable = ['title', 'description', 'image', 'sort_order', 'is_published', 'user_id'];

    protected $casts = ['is_published' => 'boolean'];

    public function getImageUrlAttribute(): ?string
    {
        return media_url($this->image);
    }
}
