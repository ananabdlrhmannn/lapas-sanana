<?php

namespace App\Models\Koperasi;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LoanPayment extends Model
{
    protected $table = 'coop_loan_payments';

    protected $fillable = ['loan_id', 'date', 'amount', 'notes'];

    protected $casts = ['date' => 'date'];

    public function loan(): BelongsTo
    {
        return $this->belongsTo(Loan::class);
    }
}
