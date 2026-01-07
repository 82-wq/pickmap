<?php

namespace App\Http\Controllers\Api\Panel\V3;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Panel\V3\UserBirthCertificateChange\StoreRequest;
use App\Http\Resources\Panel\V3\UserBirthCertificateChangeResource;
use App\Http\Resources\Panel\V3\UserOldPassportResource;
use App\Models\User;
use App\Models\UserChange;
use Illuminate\Http\Request;


class UserBirthCertificateChangeController extends Controller
{

    protected $feature = 'users';

    public function __construct()
    {
        $this->middleware('auth:sanctum');
        parent::__construct();
    }

    public function index($user_id,Request $request)
    {
        $list = UserChange::query()->where(['user_id'=>$user_id])->get();
        return success_true(UserBirthCertificateChangeResource::collection($list));
    }

    public function store($user_id,StoreRequest $request)
    {
        $save = UserChange::create(MagicQuery(UserChange::columns(), collect($request->validated()), collect([])));
        $save->refresh();
        return success_true(new UserBirthCertificateChangeResource($save),__("Save Successfully"));
    }
    public function destroy($user_id,$id,Request $request)
    {
        UserChange::query()->where(['user_id'=>$user_id,'id'=>$id])->first()->delete();
        return success_true(true,__("Delete Successfully"));
    }

}
