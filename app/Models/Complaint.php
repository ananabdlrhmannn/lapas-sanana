<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Complaint extends Model
{
    public const STATUSES = ['baru' => 'Baru', 'diproses' => 'Diproses', 'selesai' => 'Selesai', 'ditolak' => 'Ditolak'];

    public const CATEGORIES = ['Layanan Kunjungan', 'Pelayanan Petugas', 'Pembinaan Warga Binaan', 'Sarana dan Prasarana', 'Pungutan Liar / Gratifikasi', 'Lainnya'];

    protected $fillable = ['ticket', 'name', 'contact', 'category', 'message', 'status', 'admin_note', 'ip_address'];

    protected static function booted(): void
    {
        static::creating(function (Complaint $c) {
            $c->ticket = $c->ticket ?: 'ADU-'.now()->format('ymd').'-'.Str::upper(Str::random(4));
        });
    }
}
