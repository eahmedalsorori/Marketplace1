<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
class CheckHasShop
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        
        //1.التاكد اولأ من أن المستخدم مسجل دخوله
        $user = $request->user();
        if ($user) {
            //2. التحقق :هل المستخدم الحالي لدية متجر؟
            //Userالتي أنشاناها في المودل Shop()هناك نستخدم العلاقة
            if ($user->isTrader() && !$user->shop) {
                // إذا لم يكن لدية متجر  ، قم بتحويلة تلقائيا لصفحة انشاء المتجر
                return redirect()->route('trader.shop.create')
                ->with('error', '.يجب عليك إنشاء متجر أولاً للوصول إلى لوحة التحكم الخاصة بك');
            }
        }
        //3. إذا كان المستخدم لديه متجر بالفعل ، اسمح له بالمرور ومتابعة تصفح الصفحة
        return $next($request);
    }
}
