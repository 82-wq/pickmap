<?php

namespace App\Http\Controllers\Api\Panel\V1;

use App\Constants\UserConstant;
use App\Constants\WorkExperienceConstant;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Panel\V1\WorkExperienceCopyForScenarioRequest;
use App\Http\Requests\Api\Panel\V1\WorkExperienceDeleteRequest;
use App\Http\Requests\Api\Panel\V1\WorkExperienceStoreRequest;
use App\Http\Requests\Api\Panel\V1\WorkExperienceUpdateRequest;
use App\Http\Resources\Panel\V1\UserSimpleCollection;
use App\Http\Resources\Panel\V1\WorkExperienceResource;
use App\Models\Apply;
use App\Models\ApplyFamily;
use App\Models\User;
use App\Models\Visa;
use App\Models\WorkExperience;
use App\Models\WorkExperienceArchive;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class WorkExperienceController extends Controller
{

    protected $feature = 'users';

    public function __construct()
    {
        $this->middleware('auth:sanctum')->only(['index', 'store', 'update', 'destroy', 'copyForScenario']);
        $this->middleware(["permission:$this->feature.index"])->only(['index']);
        $this->middleware(["permission:$this->feature.show"])->only(['show']);
        $this->middleware(["permission:$this->feature.create"])->only(['create', 'store']);
        $this->middleware(["permission:$this->feature.edit"])->only(['edit', 'update', 'destroy', 'copyForScenario']);
        $this->middleware('ChangeAllFormat');
    }

    public function index(Request $request, User $user)
    {

        if ($request->has('duplicate') && $request->duplicate == '1') {
            return $this->duplicateWorkExperience($request->get('work_experience_id'));
        }
        if ($request->has('move_to_final_work_experience') && $request->move_to_final_work_experience == '1') {
            return $this->move_to_final_work_experience($request->get('work_experience_id'));
        }
        if ($request->has('type') && $request->type == 'scenario') {
            $work_experiences = WorkExperience::query();
            if($request->has('visa_id') && $request->has('apply_id')){
                $work_experiences = $work_experiences->where(['visa_id'=>$request->get('visa_id'),'apply_id'=>$request->get('apply_id')]);
            }
            $work_experiences = $work_experiences->where(['is_scenario'=> true,'user_id'=>$user->id]);
            $work_experiences = $work_experiences->whereNull('deleted_at');
            $work_experiences = $work_experiences->orderBy('from_date', 'asc');
            $work_experiences = $work_experiences->orderBy('to_date', 'DESC')->get();
        } else {
            $work_experiences = WorkExperience::query();
            if($request->has('visa_id') && $request->has('apply_id')){
                $work_experiences = $work_experiences->where(['visa_id'=>$request->get('visa_id'),'apply_id'=>$request->get('apply_id')]);
            }
            $work_experiences = $work_experiences->where(['user_id'=>$user->id]);
            $work_experiences = $work_experiences->whereNull('is_scenario');
            $work_experiences = $work_experiences->whereNull('deleted_at');
            $work_experiences = $work_experiences->orderBy('from_date', 'asc');
            $work_experiences = $work_experiences->orderBy('to_date', 'DESC')->get();
        }
        $userVisa = $this->UserVisas($user);
        $work_experiences_archive = WorkExperienceArchive::query()->where(['user_id' => $user->id, 'is_scenario' => 1])->count();
        return success_true([
            'work_experiences_archive_count' => $work_experiences_archive,
            'work_experience_status' => $user->work_experience_status,
            'is_work_experience_force' => HandleBooleanForResource($user->is_work_experience_force),
            'status' => UserConstant::STATUS_OF_RESUME,
            'used_for_list' => WorkExperienceConstant::getUsedForList(),
            'user' => $user,
            'userVisa' => $userVisa,
            'work_experiences' => WorkExperienceResource::collection($work_experiences)
        ]);
    }

    private function duplicateWorkExperience($id)
    {
        $workEx = WorkExperience::query()->where(['id' => $id])->first();
        $workExNew = WorkExperience::create(MagicQuery(WorkExperience::columns(), collect($workEx), collect()));
        $workExNew->title = $workExNew->title . ' copy';
        $workExNew->update();

        return success_true($workExNew);
    }

    private function move_to_final_work_experience($id)
    {
        $workEx = WorkExperience::query()->where(['id' => $id])->first();
        $workEx->update(['is_scenario'=>1]);
        return success_true($workEx);
    }

    private function UserVisas($user)
    {
        //check
        $checkApply = Apply::query()->where(['user_id' => $user->id])->first();
        if ($checkApply) {
            $applies_ID = Apply::query()->where(['user_id' => $user->id])->pluck('visa_id')->toArray() ?: [];
//            $user = User::query()->where(['id'=>$user->id])->first();
            $checkFamily = ApplyFamily::query()->where(['user_id' => $user->id])->orderBy('id', 'DESC')->first();
            if (!empty($checkFamily)) {
                $apply = Apply::query()->where(['id' => $checkFamily->apply_id])->first();
                if (!empty($apply)) {
                    $new_arr = Apply::query()->where(['user_id' => $apply->user_id])->pluck('visa_id')->toArray() ?: [];
//                    $user = User::query()->where(['id'=>$apply->user_id])->first();
//                    $a1 = [ "user" => ["info" => $user,'visas'=>$visas]];
                    $applies_ID = array_merge($applies_ID, $new_arr);
                }
            }

            $visas = Visa::query()->whereIn('id', $applies_ID)->select(['name', 'id', 'en_name', 'short_name'])->get();
            return $visas;
//            return [
//                "user" => ["info" => $user,'visas'=>$visas],
//            ];
        } else {
            // user don`t have file
            // check in family
            $checkFamily = ApplyFamily::query()->where(['user_id' => $user->id])->orderBy('id', 'DESC')->first();
            if ($checkFamily) {
                // user is in family of client
                $apply = Apply::query()->where(['id' => $checkFamily->apply_id])->first();
                if (empty($apply)) {
                    return [];
                }
                $clientId = $apply->user_id;
                $applies_ID = Apply::query()->where(['user_id' => $clientId])->pluck('visa_id');
//                $user = User::query()->where(['id'=>$clientId])->first();
                $visas = Visa::query()->whereIn('id', $applies_ID)->select(['name', 'id', 'en_name', 'short_name'])->get();
                return $visas;
//                return [
//                    "user" => ["info" => $user,'visas'=>$visas],
//                ];
            } else {
                return [];
            }
        }


    }

    public function store(WorkExperienceStoreRequest $workExperienceStoreRequest)
    {
        //find apply_id
//        $apply_id = Apply::query()->where(['user_id'=>$workExperienceStoreRequest->user_id,'visa_id'=>$workExperienceStoreRequest->visa_id])->orderByDesc('id')->first();
//        $workExperienceStoreRequest->merge(['apply_id'=>$apply_id->id]);
        $request = (object)$workExperienceStoreRequest->validated();
        if (!empty($request->used_for)) {
            $usedFor = $this->convertUsedForToStore($request->used_for);
            $request->used_for = $usedFor;
        }
        $workExperience = WorkExperience::create(MagicQuery(WorkExperience::columns(), collect($request), collect()));
        $workExperience->refresh();
        return success_true(new WorkExperienceResource($workExperience), __('created successfully'));
    }

    public function update(WorkExperienceUpdateRequest $workExperienceUpdateRequest)
    {
//        if ($workExperienceUpdateRequest->has('only_change') && $workExperienceUpdateRequest->only_change == 'visa_id') {
//            $update = WorkExperience::query()->where('id', $workExperienceUpdateRequest->id)->update(['visa_id' => $workExperienceUpdateRequest->visa_id]);
//            return success_true($update, __('updated successfully'));
//        }
        //find apply_id
//        $apply_id = Apply::query()->where(['user_id'=>$workExperienceUpdateRequest->user_id,'visa_id'=>$workExperienceUpdateRequest->visa_id])->orderByDesc('id')->first();
        $request = (object)$workExperienceUpdateRequest->validated();
        if (!empty($request->used_for)) {
            $usedFor = $this->convertUsedForToStore($request->used_for);
            $request->used_for = $usedFor;
        }
        $workExperience = WorkExperience::findOrFail($workExperienceUpdateRequest->id);
        $workExperience->update(MagicQuery(WorkExperience::columns(), collect($request), collect($workExperience)));
        $workExperience->refresh();
        return success_true(new WorkExperienceResource($workExperience), __('updated successfully'));
    }

    public function destroy(WorkExperienceDeleteRequest $workExperienceDeleteRequest)
    {
        $workExperience = WorkExperience::findOrFail($workExperienceDeleteRequest->id);
        $workExperience->deleted_at = Carbon::now();
        $workExperience->save();

        return success_true(null, __('deleted successfully'));
    }

    public function copyForScenario(WorkExperienceCopyForScenarioRequest $request)
    {
        $user = User::findOrFail($request->user_id);
        $work_experiences = $user->workExperiences;
        $user->workExperiencesScenario()->delete();
        foreach ($work_experiences as $work_experience) {
            $work_experience_new = $work_experience->replicate();
            $work_experience_new->is_scenario = true;
            $work_experience_new->save();
        }
        return success_true(__('Copied successfully'));
    }

    public function MoveToFinalWorkExperience(Request $request)
    {
        $workEx = WorkExperience::query()->where(['id'=>$request->id])->firstOrFail();
        $workEx->is_scenario = true;
        $workEx->save();
        return success_true(__('Move successfully'));
    }

    private function convertUsedForToStore($usedForList)
    {
        if (empty($usedForList)) {
            return null;
        }
        return implode(',', $usedForList);
    }

}
