<?php

namespace App\Livewire\Trader;

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Layout; // 1. استيراد خاصية القوالب الحديثة
use App\Models\Shop;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

#[Layout('layouts.app')] // 2. تحديد قالب لوحة التحكم هنا يحذف الخطأ الأحمر نهائياً!
class CreateShop extends Component
{
    use WithFileUploads;

    public $shop_name;
    public $description;
    public $logo;

    protected $rules = [
        'shop_name' => 'required|string|max:255|unique:shops,shop_name',
        'description' => 'nullable|string',
        'logo' => 'nullable|image|max:1024',
    ];

    public function save()
    {
        $this->validate();

        $logoPath = null;
        if ($this->logo) {
            $logoPath = $this->logo->store('shops/logos', 'public');
        }

        Shop::create([
            'user_id'     => Auth::id(),
            'shop_name'   => $this->shop_name, 
            'slug'        => Str::slug($this->shop_name) . '-' . time(),
            'description' => $this->description,
            'logo'        => $logoPath,
            'status'      => 'pending', // معلق بناءً على الـ enum في جدولك
        ]);

        return redirect()->route('dashboard');
    }

    public function render()
    {
        // دالة نظيفة خالية من الأسهم المعقدة التي تسبب الخطوط الحمراء
        return view('livewire.trader.create-shop');
    }
}
