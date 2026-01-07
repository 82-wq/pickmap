<?php

namespace App\Http\Controllers\Api\Panel\V3;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Panel\V3\UserPermanentResidency\StoreRequest;
use App\Http\Requests\Api\Panel\V3\UserPermanentResidency\UpdateRequest;
use App\Http\Resources\Panel\V3\UserAddressResource;
use App\Http\Resources\Panel\V3\UserBirthCertificateChangeResource;
use App\Http\Resources\Panel\V3\UserCitizenshipResource;
use App\Http\Resources\Panel\V3\UserOldPassportResource;
use App\Http\Resources\Panel\V3\UserPermanentResidencyResource;
use App\Models\Address;
use App\Models\CitizenshipOrPr;
use App\Models\User;
use App\Models\UserChange;
use Illuminate\Http\Request;


class UserPermanentResidencyController extends Controller
{

    protected $feature = 'permanent-residency';

    public function __construct()
    {
        $this->middleware('auth:sanctum');
        parent::__construct();
    }

    public function index($user_id,Request $request)
    {
        $list = CitizenshipOrPr::query()->where(['user_id'=>$user_id,'type'=>'pr'])->get();
        return success_true(UserPermanentResidencyResource::collection($list));
    }


    public function show($user_id,$id,Request $request)
    {
        $address = Address::query()->where(['user_id'=>$user_id,'id'=>$id])->firstOrFail();
        return success_true(new UserAddressResource($address));
    }

    public function store($user_id,StoreRequest $request)
    {
        $save = new CitizenshipOrPr;
        $save->user_id = $request->get('user_id');
        $save->country_id = $request->get('country_id');
        $save->status = 'waiting';
        $save->type  = 'pr';
        $save->save();
        $save->refresh();
        return success_true(new UserPermanentResidencyResource($save),__("Save Successfully"));
    }


    public function update($user_id,$id,UpdateRequest $request)
    {
        $item = CitizenshipOrPr::query()->where(['user_id'=>$user_id,'id'=>$id])->firstOrFail();
        $item->update(['country_id'=>$request->get('country_id')]);
        $item->refresh();
        return success_true(new UserAddressResource($item),__("Update Successfully"));
    }

    public function destroy($user_id,$id,Request $request)
    {
        CitizenshipOrPr::query()->where(['user_id'=>$user_id,'id'=>$id,'type'=>'pr'])->first()->delete();
        return success_true(true,__("Delete Successfully"));
    }

}
