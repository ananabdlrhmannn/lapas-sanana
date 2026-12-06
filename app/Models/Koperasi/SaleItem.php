<?php

namespace App\Models\Koperasi;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SaleItem extends Model
{
    protected $table = 'coop_sale_items';

    public $timestamps = false;

    protected $fillable = ['sale_id', 'product_id', 'product_name', 'qty', 'price', 'buy_price', 'subtotal'];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
