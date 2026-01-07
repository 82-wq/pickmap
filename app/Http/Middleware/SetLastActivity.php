<?php

namespace App\Http\Middleware;

use App\Models\LastActivityLogs;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class SetLastActivity
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if(Auth::check()){
            $user = Auth::user();
            DB::table('users')
                ->where(['id' => $user->id])
                ->update(['last_activity' => now()]);
            // ثبت زمان آخرین فعالیت

//            LastActivityLogs::query()->insert([
//                'user_id' => $user->id,
//                'ip' => $request->ip(),
//                'user_agent' => $request->userAgent(),
//                'url' => $request->fullUrl(),
//                'path' => $request->path(),
//                'method' => $request->method(),
//                                              ]);
        }
        return $next($request);
    }
}
