<?php

namespace App\Http\Controllers\Api\Panel\V3;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Panel\V3\UserCitizenship\StoreRequest;
use App\Http\Requests\Api\Panel\V3\UserCitizenship\UpdateRequest;
use App\Http\Resources\Panel\V3\UserAddressResource;
use App\Http\Resources\Panel\V3\UserCitizenshipResource;
use App\Models\Address;
use App\Models\CitizenshipOrPr;
use Illuminate\Http\Request;


class UserCitizenshipController extends Controller
{

    protected $feature = 'citizenship';

    public function __construct()
    {
        $this->middleware('auth:sanctum');
        parent::__construct();
    }

    public function index($user_id,Request $request)
    {
        $list = CitizenshipOrPr::query()->where(['user_id'=>$user_id,'type'=>'citizenship'])->get();
        return success_true(UserCitizenshipResource::collection($list));
    }


    public function show($user_id,$id,Request $request)
    {
        $address = Address::query()->where(['user_id'=>$user_id,'id'=>$id])->firstOrFail();
        return success_true(new UserAddressResource($address));
    }

    public function store($user_id,StoreRequest $request)
    {
        $save = CitizenshipOrPr::create(MagicQuery(CitizenshipOrPr::columns(), collect($request->validated()), collect([])));
        $save->refresh();
        return success_true(new UserCitizenshipResource($save),__("Save Successfully"));
    }


    public function update($user_id,$id,UpdateRequest $request)
    {
        $save = CitizenshipOrPr::query()->where(['user_id'=>$user_id,'id'=>$id])->firstOrFail();
        $save->update(MagicQuery(CitizenshipOrPr::columns(), collect($request->validated()), collect([])));
        $save->refresh();
        return success_true(new UserCitizenshipResource($save),__("Update Successfully"));
    }

    public function destroy($user_id,$id,Request $request)
    {
        CitizenshipOrPr::query()->where(['id'=>$id,'user_id'=>$user_id,'type'=>'citizenship'])->first()->delete();
        return success_true(true,__("Delete Successfully"));
    }

}
