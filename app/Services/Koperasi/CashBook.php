<?php

namespace App\Services\Koperasi;

use App\Models\Koperasi\Cash;
use Illuminate\Database\Eloquent\Model;

/** Mencatat transaksi kas otomatis dari simpanan, pinjaman, angsuran, dan warung. */
class CashBook
{
    public static function record(Model $source, string $type, int $amount, $date, string $category, string $description): Cash
    {
        return Cash::updateOrCreate(
            ['source_type' => $source->getMorphClass(), 'source_id' => $source->getKey()],
            ['type' => $type, 'amount' => $amount, 'date' => $date, 'category' => $category, 'description' => $description, 'user_id' => auth()->id()],
        );
    }

    public static function forget(Model $source): void
    {
        Cash::where('source_type', $source->getMorphClass())->where('source_id', $source->getKey())->delete();
    }
}
