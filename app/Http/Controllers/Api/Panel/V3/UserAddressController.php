<?php

namespace App\Http\Controllers\Api\Panel\V3;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Panel\V3\UserAddress\StoreRequest;
use App\Http\Requests\Api\Panel\V3\UserAddress\UpdateRequest;
use App\Http\Resources\Panel\V3\UserAddressResource;
use App\Http\Resources\Panel\V3\UserBirthCertificateChangeResource;
use App\Http\Resources\Panel\V3\UserOldPassportResource;
use App\Models\Address;
use App\Models\User;
use App\Models\UserChange;
use Illuminate\Http\Request;


class UserAddressController extends Controller
{

    protected $feature = 'addresses';

    public function __construct()
    {
        $this->middleware('auth:sanctum');
        parent::__construct();
    }

    public function index($user_id,Request $request)
    {
        $list = Address::query()->where(['user_id'=>$user_id])->get();
        return success_true(UserAddressResource::collection($list));
    }


    public function show($user_id,$id,Request $request)
    {
        $address = Address::query()->where(['user_id'=>$user_id,'id'=>$id])->firstOrFail();
        return success_true(new UserAddressResource($address));
    }

    public function store($user_id,StoreRequest $request)
    {
        $save = Address::create(MagicQuery(Address::columns(), collect($request->validated()), collect([])));
        $save->refresh();
        return success_true(new UserAddressResource($save),__("Save Successfully"));
    }


    public function update($user_id,$id,UpdateRequest $request)
    {
        $address = Address::query()->where(['user_id'=>$user_id,'id'=>$id])->firstOrFail();
        $address->update(MagicQuery(Address::columns(), collect($request->validated()), collect([])));
        $address->refresh();
        return success_true(new UserAddressResource($address),__("Update Successfully"));
    }

    public function destroy($user_id,$id,Request $request)
    {
        Address::query()->where(['user_id'=>$user_id,'id'=>$id])->first()->delete();
        return success_true(true,__("Delete Successfully"));
    }

}
