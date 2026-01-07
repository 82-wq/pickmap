<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;

class ApiLocalization
{
    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     *
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {

        if ($request->has('lang')) {
            $lang = $request->get('lang');
        }
        elseif ($request->hasHeader('lang')) {
            $lang = $request->header('lang');
            //            if (Auth::check()){
            //                User::where('id',Auth::id())->update(['lang'=>$lang]);
            //            }
        }
        elseif (Auth::check()){
            $lang = auth()->user()->lang;
        }
        else {
            $lang = 'en';
        }
        App::setLocale($lang);
        $request->merge(['lang' => $lang]);
        return $next($request);
    }
}
