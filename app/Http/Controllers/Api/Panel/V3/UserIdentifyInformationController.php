<?php

namespace App\Http\Controllers\Api\Panel\V3;
use App\Constants\UserConstant;
use App\Http\Controllers\Controller;
use App\Http\Resources\Panel\V3\UserIdentifyInformationResource;
use App\Http\Resources\Panel\V3\UserShowResource;
use App\Http\Resources\Panel\V3\UserResource;
use App\Models\User;
use Illuminate\Http\Request;


class UserIdentifyInformationController extends Controller
{

    protected $feature = 'users';

    public function __construct()
    {
        $this->middleware('auth:sanctum');
        parent::__construct();
    }

    public function index($user_id,Request $request)
    {
        $userInfo = User::query()->where(['id'=>$user_id])->with(['userMedias','userMediasArchive'])->firstOrFail();
        return success_true(new UserIdentifyInformationResource($userInfo));
    }

    public function store($user_id, Request $request)
    {
        $user = User::query()->where(['id'=>$user_id])->firstOrFail();
        $user->update(MagicQuery(User::columns(), $request, collect($user->makeVisible(['password','uph']))));
        $user->refresh();
        return success_true(new UserIdentifyInformationResource($user));
    }


}
