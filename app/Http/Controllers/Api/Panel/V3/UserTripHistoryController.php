<?php

namespace App\Http\Controllers\Api\Panel\V3;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Panel\V3\UserTripHistory\StoreRequest;
use App\Http\Requests\Api\Panel\V3\UserTripHistory\UpdateRequest;
use App\Http\Resources\Panel\V3\UserTripHistoryResource;
use App\Models\TripHistory;
use Illuminate\Http\Request;


class UserTripHistoryController extends Controller
{

    protected $feature = 'trip-history';

    public function __construct()
    {
        $this->middleware('auth:sanctum');
        parent::__construct();
    }

    public function index($user_id,Request $request)
    {
        $list = TripHistory::query()
            ->where('user_id', $user_id)
            ->with(['userMedias','userMediasArchive'])->get();
        return success_true(UserTripHistoryResource::collection($list));
    }


    public function show($user_id,$id,Request $request)
    {
        $item = TripHistory::query()->where(['user_id'=>$user_id,'id'=>$id])->firstOrFail();
        return success_true(new UserTripHistoryResource($item));
    }

    public function store($user_id,StoreRequest $request)
    {
        $save = new TripHistory();
        $save->user_id = $request->get('user_id');
        $save->is_visa_needed = $request->get('is_visa_needed');
        $save->country_id = $request->get('country_id');
        $save->state_id = $request->get('state_id');
        $save->city_id = $request->get('city_id');
        $save->enter_country_at = $request->get('enter_country_at');
        $save->exit_country_at = $request->get('exit_country_at');
        $save->travel_reason = $request->get('travel_reason');
        $save->families  = $request->get('families');
        $save->save();
        $save->refresh();
        return success_true(new UserTripHistoryResource($save),__("Save Successfully"));
    }


    public function update($user_id,$id,UpdateRequest $request)
    {
        $save = TripHistory::query()->where(['user_id'=>$user_id,'id'=>$id])->firstOrFail();
        $save->update(MagicQuery(TripHistory::columns(), collect($request->validated()), collect([])));
        $save->update(['is_visa_needed'=>$request->get('is_visa_needed')]);
        $save->refresh();
        return success_true(new UserTripHistoryResource($save),__("Update Successfully"));
    }

    public function destroy($user_id,$id,Request $request)
    {
        TripHistory::query()->where(['user_id'=>$user_id,'id'=>$id])->first()->delete();
        return success_true(true,__("Delete Successfully"));
    }

}
