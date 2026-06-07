<?php

use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\IsAdmin;
use App\Http\Middleware\IsTrader;
use App\Livewire\Trader\CreateShop;
use App\Livewire\Trader\Dashboard;

// الصفحة الرئيسية للمتجر
Route::view('/', 'welcome');

// تفعيل لوحات التحكم المحمية بـ Auth
Route::middleware(['auth', 'verified'])->group(function () {

    // لوحة التحكم الموحدة السابقة (إن كنت ما زلت تستخدمها)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // 1. لوحة تحكم العميل (Customer) - متاحة لكل من سجل دخوله
    Route::get('/customer/dashboard', function () {return view('customer.dashboard');
    })->name('customer.dashboard');

    // 2. مجموعة مسارات التاجر المحمية بحارس الـ IsTrader
    Route::middleware([IsTrader::class])->group(function () {
        Route::get('/trader/dashboard', function () {
            return view('trader.dashboard');
        })->name('trader.dashboard');
    });

    // 3. مجموعة مسارات المسؤول المحمية بحارس الـ IsAdmin
    Route::middleware([IsAdmin::class])->group(function () {
        Route::get('/admin/dashboard', function () {
            return view('admin.dashboard');
        })->name('admin.dashboard');
    });
    Route::middleware(['auth'])->group(function () {
    Route::get('/trader/create-shop', CreateShop::class)->name('trader.shop.create');
});

});
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // مسار إنشاء المتجر
    Route::get('/trader/create-shop', CreateShop::class)->name('trader.shop.create');
});

// مجموعة مسارات التجار المحمية بتسجيل الدخول
Route::middleware(['auth'])->prefix('trader')->group(function () {
// فحص إنشاء المتجر (d[f Hk ])
Route::get('/shop/create', CreateShop::class)->name('trader.shop.create');
});
require __DIR__.'/auth.php';
