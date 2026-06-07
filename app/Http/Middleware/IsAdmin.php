<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth; //<--هذا السطر الهام جدآ الذي قمنا باضافتة
class IsAdmin
{
/**
 * Handle an incoming request.
 * @param \Illuminate\Http\Request $requset
 * @param \Closure(\Illuminate\Http\Request):(\Symfony\Component\HttpFoundation\Response) $next
*/
        public function hendle(Request $requset, Closure $next) : Response
        {
            // 1.التأكد من أن المستخدم مسجل دخول
            if(Auth::check()){
                    /** @var \App\Models\User $user */
                    $user =Auth::user();
                    // 2.إذا كان Admin ، أسمحله بالمرور ومتابعة تصفح الصفحة
                    if($user->isAdmin()){
                        return $next($requset);
                    }
                    // 3.إذا لم يكن Admin وجهه تلقائيآ حسب دور Role حسابة الحالي
                    if($user->isTrader()){
                        return redirect()->route('trader.dashboard');
                    }
                    if($user->isCustomer()){
                        return redirect()->route('customer,dashborard');
                    }
        // end if check()
            }
        // 4.إذا لم يكن مسجلا للدخول اصلا ،يرسل الى صفحة الدخول الرئيسية
        return redirect()->route('login');
        }
}

