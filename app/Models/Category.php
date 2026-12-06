<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Category extends Model
{
    protected $fillable = ['name', 'slug'];

    protected static function booted(): void
    {
        static::saving(function (Category $c) {
            $c->slug = $c->slug ?: Str::slug($c->name);
        });
    }

    public function news(): HasMany
    {
        return $this->hasMany(News::class);
    }

    public static function findOrCreateByName(?string $name): ?self
    {
        $name = trim((string) $name);
        if ($name === '') {
            return null;
        }

        return static::firstOrCreate(['slug' => Str::slug($name)], ['name' => Str::title($name)]);
    }
}
