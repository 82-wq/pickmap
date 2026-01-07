<?php

namespace App\Http\Controllers\Api\Application\V3;

use App\Http\Requests\Api\Application\V3\Survey\SurveyStoreRequest;
use App\Http\Resources\Application\V3\Apply\ApplySummeryResource;
use App\Http\Resources\Application\V3\ApplyResource;
use App\Http\Resources\Application\V3\ChatCollection;
use App\Http\Resources\Application\V3\Survey\SurveyResource;
use App\Models\Apply;
use App\Models\ApplySurvey;
use App\Models\ApplySurveyResult;
use App\Models\Chat;
use App\Models\Survey;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class SurveyController extends BaseController
{


    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function index(Request $request)
    {
        $surveys = Survey::query()->where(['is_active' => 1])->whereNull('deleted_at')->firstOrFail();
        return success_true(SurveyResource::collection($surveys));
    }

    public function show($id, Request $request)
    {
        $survey = Survey::query()->where(['id' => $id, 'is_active' => 1])->whereNull('deleted_at')->firstOrFail();
        return success_true(new SurveyResource($survey));
    }

//    public function store(SurveyStoreRequest $request)
    public function store(SurveyStoreRequest $request)
    {
        $user_id = Auth::id();
        $apply = Apply::query()
            ->where(['id' => $request->get('apply_id'), 'user_id' => $user_id])->firstOrFail();
        $check = ApplySurvey::query()->where(
            [
                'user_id' => $user_id,
                'apply_id' => $request->get('apply_id'),
                'survey_id' => $request->get('survey_id'),
            ]
        )->first();

        if (!$check) {
            $ApplySurveyID = ApplySurvey::query()->insertGetId(
                [
                    'user_id' => $apply->user_id,
                    'apply_id' => $apply->id,
                    'visa_id' => $apply->visa_id,
                    'label_id' => $apply->label_id,
                    'operator_id' => $apply->operator_id,
                    'survey_id' => $request->get('survey_id'),
                ]
            );
//            return $ApplySurveyID;
            $answerObject = json_decode($request[0]);
            if(!empty($answerObject) && !empty($answerObject->answer)){
                $answer =  json_decode($request[0],true)['answer'];
            }else{
                $answer = null;
            }
//            return gettype($answer);
            if ($answer!=null) {
                foreach ($answer as $ans) {

                    $save = new ApplySurveyResult;
                    $save->apply_survey_id = $ApplySurveyID;
                    $save->survey_question_id = (int) $ans['survey_question_id'];
                    $save->survey_question_item_id = (int) $ans['survey_question_item_id'] ?: null;
                    $save->question_value = $ans['question_value'] ?: null;
                    $save->save();

                }
            }

        }
        if (!$check) {
            return success_true(true, 'Completed');
        } else {
            return success_true(false, 'Completed before!');
        }
    }

}
