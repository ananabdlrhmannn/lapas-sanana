<?php

namespace App\Models\Koperasi;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'coop_products';

    protected $fillable = ['name', 'unit', 'buy_price', 'sell_price', 'stock', 'min_stock', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function getIsLowStockAttribute(): bool
    {
        return $this->stock <= $this->min_stock;
    }
}
