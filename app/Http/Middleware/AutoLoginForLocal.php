<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AutoLoginForLocal
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
     
    
        // فقط برای لوکال/تست
        if (App::environment(['local', 'testing']) && !Auth::check()) {
            // اولین کاربر رو لاگین کن (یا هر ID که می‌خوای)
            $user = User::query()->first(); // یا ->find(1)
            if ($user) {
                Auth::login($user);
            }
        }

        return $next($request);
    
    }
}
