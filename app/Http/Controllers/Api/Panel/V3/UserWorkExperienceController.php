<?php

namespace App\Http\Controllers\Api\Panel\V3;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Panel\V3\UserWorkExperience\StoreRequest;
use App\Http\Requests\Api\Panel\V3\UserWorkExperience\UpdateRequest;
use App\Http\Resources\Panel\V3\UserWorkExperienceResource;
use App\Models\WorkExperience;
use Illuminate\Http\Request;


class UserWorkExperienceController extends Controller
{

    protected $feature = 'work-experience';

    public function __construct()
    {
        $this->middleware('auth:sanctum');
        parent::__construct();
    }

    public function index($user_id,Request $request)
    {
        $list = WorkExperience::query()
            ->where(['user_id'=>$user_id])
            ->whereNull(['is_scenario','deleted_at'])
            ->orderBy('from_date')->orderBy('to_date','DESC')
            ->with(['userMedias','userMediasArchive'])->get();
        return success_true(UserWorkExperienceResource::collection($list));
    }


    public function show($user_id,$id,Request $request)
    {
        $item = WorkExperience::query()->where(['user_id'=>$user_id,'id'=>$id])->firstOrFail();
        return success_true(new UserWorkExperienceResource($item));
    }

    public function store($user_id,StoreRequest $request)
    {
        $save = WorkExperience::query()->create(MagicQuery(WorkExperience::columns()),$request->validate(),collect([]))->firstOrFail();
        $save->refresh();
        return success_true(new UserWorkExperienceResource($save),__("Save Successfully"));
    }


    public function update($user_id,$id,UpdateRequest $request)
    {
        $save = WorkExperience::query()->where(['user_id'=>$user_id,'id'=>$id])->firstOrFail();
        $save->update(MagicQuery(WorkExperience::columns(), collect($request->validated()), collect([])));
        $save->update(['has_insurance'=>$request->get('has_insurance')]);
        $save->refresh();
        return success_true(new UserWorkExperienceResource($save),__("Update Successfully"));
    }

    public function destroy($user_id,$id,Request $request)
    {
        WorkExperience::query()->where(['user_id'=>$user_id,'id'=>$id])->first()->delete();
        return success_true(true,__("Delete Successfully"));
    }

}
