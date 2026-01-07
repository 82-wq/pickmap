<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;

class LogoutAfter24Hours
{
    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Closure $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
//        if (Auth::check()) {
            //session('lastActivityTime');
//            $lastActivity = Auth::user()->last_activity;

//            dd($lastActivity);
            // اگر زمان فعالیت آخر موجود باشد
//            if ($lastActivity) {
//                $elapsedTime = Carbon::parse($lastActivity)->diffInMinutes(Carbon::now());

//                dd($elapsedTime);
                // بررسی زمان (بیشتر از 1440 دقیقه)
                // hour * min
//                if ($elapsedTime > (8*60)) { // 24 ساعت = 1440 دقیقه
//                    Auth::logout();
//                    return redirect('/login')->with('error', 'شما بیش از 3 ساعت غیرفعال بودید و از حساب کاربری خود خارج شدید.');
//                }
//            }
//            Auth::user()->update(['last_activity' => Carbon::now()]);

            // به‌روزرسانی زمان فعالیت آخر
            //session(['lastActivityTime' => time()]);
//        }
        return $next($request);
    }
}
