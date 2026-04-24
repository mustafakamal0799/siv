<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductRecipe extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'material_product',
        'quantity',
    ];

    public function material()
    {
        return $this->belongsTo(Product::class, 'material_product');
    }

    public function service()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
