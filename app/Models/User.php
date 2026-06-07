<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Models\Shop;
// تأكد من وجود هذا السطر بالـ الـ use ليرتاح الخط الأحمر عند HasOne
class User extends Authenticatable
{
    use HasFactory, Notifiable;
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'status',
    ];
    protected $hidden = [
        'password',
        'remember_token',
    ];
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];
    public function shop(): HasOne
    {
        return $this->hasOne(Shop::class,'user_id');
        //لكل تاجر متجر واحد فقط
    }
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
    public function isTrader(): bool
    {
        return $this->role === 'trader';
    }
    /**
     * تعديل: تحويل حرف C إلى حرف صغير customer ليطابق تماماً المدخلات
     */
    public function isCustomer(): bool
    {
        return $this->role === 'customer';
    }

}

