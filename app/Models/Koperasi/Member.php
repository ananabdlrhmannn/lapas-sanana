<?php

namespace App\Models\Koperasi;

use App\Models\Kepegawaian\Employee;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Member extends Model
{
    protected $table = 'coop_members';

    protected $fillable = ['member_no', 'employee_id', 'name', 'nip', 'phone', 'joined_at', 'status', 'notes'];

    protected $casts = ['joined_at' => 'date'];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function savings(): HasMany
    {
        return $this->hasMany(Saving::class)->orderByDesc('date')->orderByDesc('id');
    }

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class)->orderByDesc('date');
    }

    public function savingBalance(?string $type = null): int
    {
        $q = $this->savings()->getQuery()->reorder();
        if ($type) {
            $q->where('type', $type);
        }

        return (int) (clone $q)->where('direction', 'setor')->sum('amount') - (int) (clone $q)->where('direction', 'tarik')->sum('amount');
    }

    public static function nextNumber(): string
    {
        $last = static::where('member_no', 'like', 'KOP-%')->orderByDesc('id')->value('member_no');
        $n = $last ? ((int) substr($last, 4)) + 1 : 1;

        return 'KOP-'.str_pad((string) $n, 4, '0', STR_PAD_LEFT);
    }
}
