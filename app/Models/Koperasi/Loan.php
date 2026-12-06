<?php

namespace App\Models\Koperasi;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Loan extends Model
{
    protected $table = 'coop_loans';

    protected $fillable = ['loan_no', 'member_id', 'date', 'principal', 'interest_rate', 'tenor_months', 'installment', 'total', 'purpose', 'status'];

    protected $casts = ['date' => 'date', 'interest_rate' => 'float'];

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(LoanPayment::class)->orderBy('date')->orderBy('id');
    }

    /** Bunga flat per bulan: angsuran = pokok/tenor + pokok × bunga%. Dibulatkan ke atas per Rp100. */
    public static function calculate(int $principal, float $rate, int $tenor): array
    {
        $raw = $principal / max($tenor, 1) + $principal * $rate / 100;
        $installment = (int) (ceil($raw / 100) * 100);

        return ['installment' => $installment, 'total' => $installment * $tenor];
    }

    public function getPaidAttribute(): int
    {
        return (int) ($this->payments_sum_amount ?? $this->payments()->sum('amount'));
    }

    public function getRemainingAttribute(): int
    {
        return max(0, $this->total - $this->paid);
    }

    public function refreshStatus(): void
    {
        $paid = (int) $this->payments()->sum('amount');
        $this->forceFill(['status' => $paid >= $this->total ? 'lunas' : 'berjalan'])->saveQuietly();
    }

    public static function nextNumber(): string
    {
        $prefix = 'PJM-'.now()->format('ym').'-';
        $last = static::where('loan_no', 'like', $prefix.'%')->orderByDesc('id')->value('loan_no');

        return $prefix.str_pad((string) ($last ? (int) substr($last, -3) + 1 : 1), 3, '0', STR_PAD_LEFT);
    }
}
