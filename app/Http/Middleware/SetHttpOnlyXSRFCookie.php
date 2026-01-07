<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class SetHttpOnlyXSRFCookie
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        // Check if XSRF-TOKEN cookie is already set
        if ($request->hasCookie('XSRF-TOKEN')) {
            $isSecure = $request->isSecure(); // True if request is over HTTPS
            // Set the cookie with HttpOnly flag
            //public function
            //$response->cookie($name, $value, $minutes = 0, $path = null, $domain = null, $secure = false, $httpOnly = false, $sameSite = null);

//            $response->cookie('XSRF-TOKEN', $request->cookie('XSRF-TOKEN'), null, null, null, true, true);

            //comment for EXCEL download check it
            //$response->cookie('XSRF-TOKEN', $request->cookie('XSRF-TOKEN'), null, null, null, $isSecure, true);
        }

        return $response;
    }
}
