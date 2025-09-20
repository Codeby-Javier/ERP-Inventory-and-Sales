<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    /**
     * Daftar kolom yang boleh di-mass-assign.
     */
    protected $fillable = [
        'name',
        'description',  // tetap ada
        'price',
        'stock',
        'category_id',  // tetap ada
    ];

    /* ---------- relasi ---------- */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }
}