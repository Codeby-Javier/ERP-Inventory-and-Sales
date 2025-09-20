<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'status', 'total_amount'
    ];

    /* ---------- relasi yang sudah ada ---------- */
    public function customer()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /* ---------- relasi items (sudah ada, tinggal pastikan) ---------- */
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    /* ---------- mutator untuk total otomatis ---------- */
    public function getCalculatedTotalAttribute()
    {
        return $this->items->sum('subtotal');
    }
}