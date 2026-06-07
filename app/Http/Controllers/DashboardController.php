<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use APP\Models\User;

class DashboardController extends Controller
    {
        public function index()
        {
                /** @var User $user */
                $user = Auth::user();
                // If no authenticated user, redirect to login
                // 1.حماية أولية : إذا لم يكن مسجلآ أقطعه فورآ لصفحة تسجيل الدخول
                if (!$user) {
                    return redirect()->route('login');
                }
                // 2.فحص دور المسؤول (Admin)
                if($user->isAdmin()){return view ('admin.dashboard');}
                // التفصيل الصغير المهم جداً: فحص دور المستخدم وتوجيهه لملفه المنفصل
                // Use method_exists to avoid calling undefined methods on the User model.
                    // 3.فحص دورة التاجر (Trader)
                if ($user->isTrader()) {
                if(!$user->shop){
                                             // تفضيل ذكي : إذا كان تاجر وليس لدية
                    
                        return redirect()->route('trader.shop.createShop');
                    }else{
                        // إذا كان تاجر ولديه متجر ، وجهه لملف التاجر Dashboard الخاص به
                        return view('trader.dashboard');
                    }    
                // Default to customer dashboard when no admin/trader detected
                }
                return view('customer.dashboard');    

        
        }
        }
