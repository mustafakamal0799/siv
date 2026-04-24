<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaleItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'sale_id',
        'product_id',
        'product_price_id',
        'product_unit_id',
        'cost_price',
        'qty',
        'price',
        'subtotal'
    ];

    public function product() 
    { 
        return $this->belongsTo(Product::class); 
    }

     // Tambahkan relasi ini
    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }

    public function productUnit()
    {
        return $this->belongsTo(ProductUnit::class);
    }

    public function productPrice()
    {
        return $this->belongsTo(ProductPrice::class);
    }
}
