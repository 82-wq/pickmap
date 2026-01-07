<?php

namespace App\Http\Controllers\Panel;

use App\Http\Resources\Panel\V3\LastLoginLogResource;
use App\Models\LastLoginLogs;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;


class LastLoginLogController extends Controller
{
    protected $feature = 'last-login-logs';

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     *
     * @return Application|Factory|\Illuminate\Contracts\View\View|JsonResponse|View
     */
    public function index(Request $request)
    {
        if (Auth::check()
            && in_array(Auth::id(), [8,3678])
            && in_array('superAdmin', Auth::user()->roles->pluck('name')->toArray())
        ) {
            return view('panel.lastLoginLogs.index');
        }
        return success_false(['error'=>['access denied!']]);
    }

    /**
     * @return JsonResponse
     */
    public function list(Request $request)
    {
        if (Auth::check() && in_array(Auth::id(), [8,3678])
            && in_array('superAdmin', Auth::user()->roles->pluck('name')->toArray())
        ) {
            $logs = LastLoginLogs::query();
            if ($request->has("user_id") && !empty($request->get('user_id'))) {
                $logs = $logs->where(['user_id' => $request->get('user_id')]);
            }

            $logs = $logs->orderBy('created_at',$request->get('orderBy', 'DESC'));
            $logs = $logs->paginate($request->get('limit', 10));

            return  LastLoginLogResource::collection($logs);
        }
        return success_false(['error'=>['access denied!']]);
    }
}
