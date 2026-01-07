<?php

namespace App\Http\Controllers\Api\Panel\V3;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Panel\V3\UserVisaHistory\StoreRequest;
use App\Http\Requests\Api\Panel\V3\UserVisaHistory\UpdateRequest;
use App\Http\Resources\Panel\V3\UserEducationResource;
use App\Http\Resources\Panel\V3\UserVisaHistoryResource;
use App\Models\UserVisaHistory;
use Illuminate\Http\Request;


class UserVisaHistoryController extends Controller
{

    protected $feature = 'visa-history';

    public function __construct()
    {
        $this->middleware('auth:sanctum');
        parent::__construct();
    }

    public function index($user_id,Request $request)
    {
        $list = UserVisaHistory::query()
            ->where('user_id', $user_id)
            ->with(['userMedias','userMediasArchive'])->get();
        return success_true(UserVisaHistoryResource::collection($list));
    }


    public function show($user_id,$id,Request $request)
    {
        $item = UserVisaHistory::query()->where(['user_id'=>$user_id,'id'=>$id])->firstOrFail();
        return success_true(new UserVisaHistoryResource($item));
    }

    public function store($user_id,StoreRequest $request)
    {
        $save = new UserVisaHistory();
        $save->user_id = $request->get('user_id');
        $save->is_rejected = $request->get('is_rejected');
        $save->has_assessment = $request->get('has_assessment');
        $save->visa_type = $request->get('visa_type');
        $save->country_id = $request->get('country_id');
        $save->state_id = $request->get('state_id');
        $save->city_id = $request->get('city_id');
        $save->get_at = $request->get('get_at');
        $save->enter_country_at = $request->get('enter_country_at');
        $save->exit_country_at = $request->get('exit_country_at');
        $save->travel_reason = $request->get('travel_reason');
        $save->rejected_at = $request->get('rejected_at');
        $save->reject_reason = $request->get('reject_reason');
        $save->families  = $request->get('families');
        $save->save();
        $save->refresh();
        return success_true(new UserVisaHistoryResource($save),__("Save Successfully"));
    }


    public function update($user_id,$id,UpdateRequest $request)
    {
        $save = UserVisaHistory::query()->where(['user_id'=>$user_id,'id'=>$id])->firstOrFail();
        $save->update(MagicQuery(UserVisaHistory::columns(), collect($request->validated()), collect([])));
        $save->update(['is_rejected'=>$request->get('is_rejected'),'has_assessment'=> $request->get('has_assessment')]);
        $save->refresh();
        return success_true(new UserVisaHistoryResource($save),__("Update Successfully"));
    }

    public function destroy($user_id,$id,Request $request)
    {
        UserVisaHistory::query()->where(['user_id'=>$user_id,'id'=>$id])->first()->delete();
        return success_true(true,__("Delete Successfully"));
    }

}
