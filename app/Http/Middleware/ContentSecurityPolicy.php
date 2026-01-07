<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ContentSecurityPolicy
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
        // Generate a nonce
        $nonce = base64_encode(random_bytes(16)); // Generate a random base64 nonce
        $response = $next($request);


        // Add the Content-Security-Policy header
//        $response->headers->set('Content-Security-Policy', "default-src 'self'; script-src 'self' https://visapickmap.com 'unsafe-inline'; script-src 'self' https://www.google.com 'unsafe-inline'; script-src 'self' https://fonts.googleapis.com 'unsafe-inline'; style-src 'self' 'unsafe-inline'; img-src *; connect-src 'self';");
//
//        // Add the nonce to the response so it can be used in the view
        $response->setContent(str_replace('</head>', "<meta name='csp-nonce' content='{$nonce}'></head>", $response->getContent()));


        return $response;
    }
}
