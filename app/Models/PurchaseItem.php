<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'purchase_id',
        'product_unit_id',
        'quantity',
        'price',
        'subtotal'
    ];

    public function product() {
        return $this->belongsTo(Product::class);
    }

    public function productUnit() {
        return $this->belongsTo(ProductUnit::class);
    }

    public function purchase() 
    {
        return $this->belongsTo(Purchase::class);
    }
}
