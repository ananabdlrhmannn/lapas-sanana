<?php

namespace App\Models\Koperasi;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sale extends Model
{
    protected $table = 'coop_sales';

    protected $fillable = ['invoice_no', 'date', 'member_id', 'customer', 'total', 'user_id'];

    protected $casts = ['date' => 'date'];

    public function items(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function nextNumber(): string
    {
        $prefix = 'WRG-'.now()->format('ymd').'-';
        $last = static::where('invoice_no', 'like', $prefix.'%')->orderByDesc('id')->value('invoice_no');

        return $prefix.str_pad((string) ($last ? (int) substr($last, -3) + 1 : 1), 3, '0', STR_PAD_LEFT);
    }
}
