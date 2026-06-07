<?php

namespace App\Livewire\Trader;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]

class Dashboard extends Component
{

public function render()
    {
        // جلب متجر التاجر الحالي لعرضه في اللوحة بناءً على العلاقة
        $shop = Auth::user()->shop;

        // تحديد مسار العرض مع إسناد الـ Layout الرئيسي للموقع ليظهر الهيدر والسايدبار بشكل سليم
        return view('trader.dashboard',['shop' => $shop] ,compact('shop')); 
    }
}

