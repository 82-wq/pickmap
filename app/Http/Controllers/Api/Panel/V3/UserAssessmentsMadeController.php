<?php

namespace App\Http\Controllers\Api\Panel\V3;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Panel\V3\UserAssessmentMade\StoreRequest;
use App\Http\Requests\Api\Panel\V3\UserAssessmentMade\UpdateRequest;
use App\Http\Resources\Panel\V3\UserAssessmentMadeResource;
use App\Models\UserAssessmentMade;
use Illuminate\Http\Request;


class UserAssessmentsMadeController extends Controller
{

    protected $feature = 'assessment-made';

    public function __construct()
    {
        $this->middleware('auth:sanctum');
        parent::__construct();
    }

    public function index($user_id,Request $request)
    {
        $list = UserAssessmentMade::query()->where(['user_id'=>$user_id])->get();
        return success_true(UserAssessmentMadeResource::collection($list));
    }


    public function show($user_id,$id,Request $request)
    {
        $address = UserAssessmentMade::query()->where(['user_id'=>$user_id,'id'=>$id])->firstOrFail();
        return success_true(new UserAssessmentMadeResource($address));
    }

    public function store($user_id,StoreRequest $request)
    {
        $save = UserAssessmentMade::create(MagicQuery(UserAssessmentMade::columns(), collect($request->validated()), collect([])));
        $save->refresh();
        return success_true(new UserAssessmentMadeResource($save),__("Save Successfully"));
    }


    public function update($user_id,$id,UpdateRequest $request)
    {
        $save = UserAssessmentMade::query()->where(['user_id'=>$user_id,'id'=>$id])->firstOrFail();
        $save->update(MagicQuery(UserAssessmentMade::columns(), collect($request->validated()), collect([])));
        $save->refresh();
        return success_true(new UserAssessmentMadeResource($save),__("Update Successfully"));
    }

    public function destroy($user_id,$id,Request $request)
    {
        UserAssessmentMade::query()->where(['user_id'=>$user_id,'id'=>$id])->first()->delete();
        return success_true(true,__("Delete Successfully"));
    }

}
