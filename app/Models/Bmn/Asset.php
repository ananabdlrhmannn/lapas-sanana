<?php

namespace App\Models\Bmn;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Asset extends Model
{
    public const CATEGORIES = ['Tanah', 'Gedung dan Bangunan', 'Peralatan dan Mesin', 'Alat Angkutan', 'Alat Kantor dan Rumah Tangga', 'Komputer dan TIK', 'Alat Keamanan', 'Jalan, Irigasi dan Jaringan', 'Aset Tetap Lainnya', 'Persediaan', 'Surat Berharga / Dokumen'];

    public const CONDITIONS = ['Baik', 'Rusak Ringan', 'Rusak Berat'];

    public const STATUSES = ['Aktif', 'Dipinjam', 'Usul Hapus', 'Dihapus'];

    protected $fillable = ['code', 'nup', 'name', 'category', 'brand', 'specification', 'acquired_at', 'value', 'quantity', 'unit', 'condition', 'location', 'holder', 'status', 'notes'];

    protected $casts = ['acquired_at' => 'date'];

    protected static function booted(): void
    {
        static::creating(fn (Asset $a) => $a->qr_token = $a->qr_token ?: Str::lower(Str::random(24)));
    }

    public function files(): HasMany
    {
        return $this->hasMany(AssetFile::class)->latest();
    }

    public function images(): HasMany
    {
        return $this->hasMany(AssetFile::class)->where('kind', 'image')->latest();
    }

    public function documents(): HasMany
    {
        return $this->hasMany(AssetFile::class)->where('kind', 'document')->latest();
    }

    public function coverImage(): HasOne
    {
        return $this->hasOne(AssetFile::class)->where('kind', 'image')->oldestOfMany();
    }

    public function getScanUrlAttribute(): string
    {
        return route('assets.scan', $this->qr_token);
    }

    public function getFullCodeAttribute(): string
    {
        return $this->code.($this->nup ? ' / '.$this->nup : '');
    }
}
