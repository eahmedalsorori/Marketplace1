<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use app\Models\User;

class Shop extends Model
{
protected $fillable = [
        'user_id',
        'shop_name',
        'slug',
        'description',
        'logo',
        'status',  
    ];
    // المتجر ينتمي إلى مستخدم (تاجر)
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // المتجر يمتلك العديد من المنتجات
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}

