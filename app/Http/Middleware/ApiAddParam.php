<?php

namespace App\Http\Middleware;

use App\Models\Apply;
use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ApiAddParam
{
    /**
     * Handle an incoming request.
     *
     * @param Request $request
     * @param Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     *
     * @return Response|RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        if ($request->has('apply_id')) {
            $apply = Apply::where(['id'=>$request->apply_id,'user_id'=>auth()->id()])->first();
            if (!empty($apply)){
                $request->merge(['visa_id' => $apply->visa_id]);
            }
        }
        return $next($request);
    }
}
