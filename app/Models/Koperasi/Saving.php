<?php

namespace App\Models\Koperasi;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Saving extends Model
{
    protected $table = 'coop_savings';

    public const TYPES = ['pokok' => 'Simpanan Pokok', 'wajib' => 'Simpanan Wajib', 'sukarela' => 'Simpanan Sukarela'];

    protected $fillable = ['member_id', 'date', 'type', 'direction', 'amount', 'notes'];

    protected $casts = ['date' => 'date'];

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }
}
