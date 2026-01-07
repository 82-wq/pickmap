<?php

namespace App\Http\Controllers\Api\Panel\V1;

use App\Http\Controllers\Controller;
use App\Models\WorkExperience;
use App\Models\WorkExperienceArchive;
use Illuminate\Http\Request;

class WorkExperienceArchiveController extends Controller
{
    public function index(Request $request)
    {
        if ($request->type=='store'){
            $this->store($request);
            return success_true('','succcess');
        }else{
            $WorkExperienceArchive = $this->list($request);
            return view('panel.user.edit.final-work-experience.archiveWorkExpModalContent',['WorkExperienceArchive'=>$WorkExperienceArchive]);
        }
    }


    public function list($request)
    {
        $user_id = $request->user_id;
        $apply_id = $request->apply_id;
        $visa_id = $request->visa_id;
        return WorkExperienceArchive::query()->where(['user_id'=>$user_id,'visa_id'=>$visa_id,'apply_id'=>$apply_id,'is_scenario'=>1])->with(['country','state','city'])->get();
    }
    public function store($request)
    {
        $user_id = $request->user_id;
        $apply_id = $request->apply_id;
        $visa_id = $request->visa_id;
        $archive_name = $request->archive_name;
        WorkExperienceArchive::query()->where(['user_id'=>$user_id,'visa_id'=>$visa_id,'apply_id'=>$apply_id,'is_scenario'=>1])->delete();
        $workExps = WorkExperience::query()->where(['user_id'=>$user_id,'visa_id'=>$visa_id,'apply_id'=>$apply_id,'is_scenario'=>1])->get();
        foreach ($workExps as $workExp){
            WorkExperienceArchive::query()->insert([
                'user_id' => $workExp->user_id,
                'visa_id' => $workExp->visa_id,
                'apply_id' => $workExp->apply_id,
                'archive_name' => $archive_name,
                'work_experiences_id' => $workExp->id,
                'title' => $workExp->title,
                'code' => $workExp->code,
                'code_description' => $workExp->code_description,
                'used_for' => $workExp->used_for,
                'company' => $workExp->company,
                'has_insurance' => $workExp->has_insurance,
                'country_id' => $workExp->country_id,
                'state_id' => $workExp->state_id,
                'city_id' => $workExp->city_id,
                'address' => $workExp->address,
                'from_date' => $workExp->from_date,
                'to_date' => $workExp->to_date,
                'is_until_now' => $workExp->is_until_now,
                'description' => $workExp->description,
                'type' => $workExp->type,
                'hours' => $workExp->hours,
                'user_draft' => $workExp->user_draft,
                'user_draft_status' => $workExp->user_draft_status,
                'user_draft_reject_note' => $workExp->user_draft_reject_note,
                'status' => $workExp->status,
                'reject_note' => $workExp->reject_note,
                'is_scenario' => $workExp->is_scenario,
                'created_at' => $workExp->created_at,
                'updated_at' => $workExp->updated_at,
            ]);
        }
    }
}
