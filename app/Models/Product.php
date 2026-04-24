<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_barang',
        'kode_barang',
        'type',
        'unit_id',
        'stok_barang',
        'minimal_barang',
        'foto_barang',
        'harga_beli',
    ];

    public function pendapatan()
    {
        return $this->hasMany(Pendapatan::class);
    }

    public function unit() {
        return $this->belongsTo(Unit::class);
    }

    public function units()
    {
        return $this->hasMany(ProductUnit::class);
    }

    public function recipes()
    {
        return $this->hasMany(ProductRecipe::class, 'product_id');
    }

    public function prices()
    {
        return $this->hasMany(ProductPrice::class);
    }

    public function stockMovements() {
        return $this->hasMany(StockMovement::class);
    }
}
