<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Official extends Model
{
    public const LEVELS = [
        1 => 'Pimpinan',
        2 => 'Pejabat Struktural',
        3 => 'Pejabat Pelaksana',
    ];

    protected $fillable = ['name', 'position', 'nip', 'photo', 'level', 'sort_order', 'is_active'];

    protected $casts = ['is_active' => 'boolean', 'level' => 'integer'];

    /** NIP dengan format baku: 19780101 200501 1 001 */
    public function getNipFormattedAttribute(): ?string
    {
        if (! $this->nip) {
            return null;
        }
        if (strlen($this->nip) !== 18) {
            return $this->nip;
        }

        return substr($this->nip, 0, 8).' '.substr($this->nip, 8, 6).' '.substr($this->nip, 14, 1).' '.substr($this->nip, 15, 3);
    }

    public function getPhotoUrlAttribute(): ?string
    {
        return media_url($this->photo);
    }

    public function getInitialsAttribute(): string
    {
        $clean = preg_replace('/,.*$/', '', $this->name); // buang gelar di belakang koma
        $words = array_values(array_filter(preg_split('/\s+/', trim($clean)), fn ($w) => ! str_ends_with($w, '.')));

        return strtoupper(substr($words[0] ?? 'X', 0, 1).substr($words[1] ?? '', 0, 1));
    }
}
