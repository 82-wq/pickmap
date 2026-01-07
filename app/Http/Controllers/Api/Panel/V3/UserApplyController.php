<?php

namespace App\Http\Controllers\Api\Panel\V3;
use App\Http\Controllers\Controller;
use App\Http\Resources\Panel\V3\UserApplyResource;
use App\Models\Apply;
use Illuminate\Http\Request;


class UserApplyController extends Controller
{

    protected $feature = 'applies';

    public function __construct()
    {
        $this->middleware('auth:sanctum')->except('index');
        parent::__construct();
    }

    public function index(Request $request)
    {
        $applies = Apply::query()->where(['user_id'=>$request->get('user_id')])->get();
        return success_true(UserApplyResource::collection($applies));
    }

}
