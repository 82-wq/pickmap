<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Gate;
use Auth;

class Admin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $user= $request->user()->roles->pluck('name')->toArray();
        if (in_array('superAdmin',$user)){
            return $next($request);
        }
        else{
            return redirect('/');
        }
    }
}
