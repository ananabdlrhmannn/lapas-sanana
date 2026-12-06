<?php

namespace App\Models\Koperasi;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Cash extends Model
{
    protected $table = 'coop_cash';

    public const CATEGORIES_IN = ['Simpanan Anggota', 'Angsuran Pinjaman', 'Penjualan Warung', 'Pendapatan Lain', 'Saldo Awal'];

    public const CATEGORIES_OUT = ['Pencairan Pinjaman', 'Penarikan Simpanan', 'Belanja Warung', 'Biaya Operasional', 'Pembagian SHU', 'Pengeluaran Lain'];

    protected $fillable = ['date', 'type', 'category', 'description', 'amount', 'attachment', 'source_type', 'source_id', 'user_id'];

    protected $casts = ['date' => 'date'];

    public function source(): MorphTo
    {
        return $this->morphTo();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getIsAutomaticAttribute(): bool
    {
        return $this->source_type !== null;
    }

    public static function balance(?string $until = null): int
    {
        $q = static::query()->when($until, fn ($w) => $w->where('date', '<=', $until));

        return (int) (clone $q)->where('type', 'masuk')->sum('amount') - (int) (clone $q)->where('type', 'keluar')->sum('amount');
    }
}
