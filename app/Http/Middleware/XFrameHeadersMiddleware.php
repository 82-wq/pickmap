<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class XFrameHeadersMiddleware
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

        $allowedOrigins = [
            'https://visapickmap.com',
            'https://app.visapickmap.com',
            'https://app.pickmap.ir',
        ];

        $requestOrigin = $_SERVER['HTTP_ORIGIN'] ?? '';

        if(auth()->check() && $request->is('laravel-filemanager')){
            $response->headers->remove('X-Frame-Options','ALLOW');
            // Alternatively, you can also set Content-Security-Policy if necessary
            $response->headers->set('Content-Security-Policy', "frame-ancestors 'self' https://visapickmap.com");
            return $response;
        }
        if (in_array($requestOrigin, $allowedOrigins)) {
            // This allows the specified origins to frame the content
            $response->headers->set('X-Frame-Options', 'ALLOW-FROM ' . $requestOrigin);
            // It's also a good idea to set Content-Security-Policy if applicable
            $response->headers->set('Content-Security-Policy', "frame-ancestors 'self' $requestOrigin");
        } else {
            // Default to denying frame embedding
            $response->headers->set('X-Frame-Options', 'DENY');
        }

        return $response;
    }
}
