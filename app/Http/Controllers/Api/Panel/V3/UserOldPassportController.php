<?php

namespace App\Http\Controllers\Api\Panel\V3;
use App\Http\Controllers\Controller;
use App\Http\Resources\Panel\V3\UserOldPassportResource;
use App\Models\User;
use Illuminate\Http\Request;


class UserOldPassportController extends Controller
{
    protected $feature = 'users';

    public function __construct()
    {
        $this->middleware('auth:sanctum');
        parent::__construct();
    }

    //fetch user old passport data from users Table
    public function index($user_id,Request $request)
    {
        $user = User::query()->where(['id'=>$user_id])->with(['oldPassportCountry'])->firstOrFail();
        return success_true(new UserOldPassportResource($user));
    }

    //update old passport data in users Table
    public function store($user_id, Request $request)
    {
        $user = User::query()->where(['id'=>$user_id])->firstOrFail();
        $user->old_passport_is_active = $request->get('old_passport_is_active');
        $user->old_passport_number = $request->get('old_passport_number');
        $user->old_passport_country_id = $request->get('old_passport_country_id');
        $user->old_passport_first_name = $request->get('old_passport_first_name');
        $user->old_passport_last_name = $request->get('old_passport_last_name');
        $user->old_passport_created_at = $request->get('old_passport_created_at');
        $user->old_passport_expired_at = $request->get('old_passport_expired_at');
        $user->save();
        $user->refresh();
        return success_true(new UserOldPassportResource($user),__("Update successfully"));
    }
}
