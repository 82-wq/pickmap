<?php

namespace App\Http\Controllers\Panel;

use App\Http\Resources\Panel\V3\LogResource;
use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Http\Request;
use Illuminate\View\View;


class LogController extends Controller
{
    protected $feature = 'logs';

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|JsonResponse|View
     */
    public function index(Request $request)
    {
        if (Auth::check()  && in_array(Auth::id(), [8,3678])
            && in_array('superAdmin', Auth::user()->roles->pluck('name')->toArray())
        ) {
            return view('panel.logs.index');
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
            $logs = ActivityLog::query();
            if ($request->has("user_id") && !empty($request->get('user_id'))) {
                $logs = $logs->where(['causer_id' => $request->get('user_id')]);
            }
            if ($request->has("model") && !empty($request->get('model'))) {
                $logs = $logs->where(['subject_type' => $request->get('model')]);
            }
            if ($request->has("model_id") && !empty($request->get('model_id'))) {
                $logs = $logs->where(['subject_id' => $request->get('model_id')]);
            }
            if ($request->has("action") && !empty($request->get('action'))) {
                $logs = $logs->where(['description' => $request->get('action')]);
            }

            $logs = $logs->orderBy('created_at',$request->get('orderBy', 'DESC'));
            $logs = $logs->paginate($request->get('limit', 10));

            return  LogResource::collection($logs);
        }
        return success_false(['error'=>['access denied!']]);
    }
}
