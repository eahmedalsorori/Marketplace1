<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable = [
        'shop_id',
        'user_id',
        'name',
        'slug',
        'description',
        'price',
        'discount_price',
        'stock',
        'cover_image',
        'status',
    ];
// العلاقة العكسية بين المنتج والمستخدم حيث المنتج ينتمي لمستخدم واحد فقط
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
