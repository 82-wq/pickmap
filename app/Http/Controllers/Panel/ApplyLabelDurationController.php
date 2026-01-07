<?php

namespace App\Http\Controllers\Panel;

use App\Constants\ActionPlanConstant;
use App\Constants\OperatorReportConstant;
use App\Http\Controllers\Controller;
use App\Http\Controllers\FarazSMS;
use App\Http\Requests\Panel\ApplyLineupRequest;
use App\Models\ActionPlan;
use App\Models\ActionPlanNotification;
use App\Models\ActionPlanUser;
use App\Models\Apply;
use App\Models\ApplyLabelChanges;
use App\Models\ApplyLabelDuration;
use App\Models\ApplyLineup;
use App\Models\ApplySurvey;
use App\Models\Label;
use App\Models\Survey;
use App\Models\User;
use App\Models\Visa;
use App\Notifications\FirebaseNotification;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Notification;

class ApplyLabelDurationController extends Controller
{

    protected $feature = 'applies';

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     *
     * @return array
     */
    public function store(Request $request)
    {


        $end_date = $this->returnEndDate($request->get('label_id'), ($request->step_duration_by_apply?$request->step_duration_by_apply:0));

        $final_end_date = $this->returnFinalEndDate($end_date, $request->extends_date?$request->extends_date:0);



        //check
        $check = ApplyLabelDuration::query()->where(['apply_id'=>$request->apply_id,'is_active'=>1])->first();
        if($check && $request->label_id == $check->label_id){
            //update extends date only
        }

        ApplyLabelDuration::query()->where(['apply_id'=>$request->apply_id,'is_active'=>1])->update([
            'exit_date' => Carbon::now(),
        ]);
        ApplyLabelDuration::query()->where(['apply_id'=>$request->apply_id])->update([
            'is_active' => 0,
        ]);
        ApplyLabelDuration::query()->insert([
            'operator_id' => auth()->user()->id,
            'label_id' => $request->label_id,
            'apply_id' => $request->apply_id,
            'step_duration_by_apply' => $request->step_duration_by_apply,
            'extends_date' => $request->extends_date??0,
            'end_date' => $end_date??null,
            'final_end_date' => $final_end_date??null,
            'who_request_extra_date' => $request->who_request_extra_date,
            'reason' => $request->reason,
            'description' => $request->description,
            'exit_date' => null,
            'is_active' => 1,
        ]);




        if(empty($request->extends_date)){
            $this->CheckSurvey($request->apply_id);
            $this->makeActionPlanToFinanceForSkill($request->apply_id);
        }
        return success_true(true,'Change Successfully');
    }

    private function makeActionPlanToFinanceForSkill($applyID)
    {
        $apply = Apply::find($applyID);
        $arr = [];

        if($apply->visa_id == 6 && $apply->contract_package_id != 46 && $apply->label_id == 50){
            //قسط دوم
            $arr = [
                'apply_id' => $apply->id,
                'client_id' => $apply->user_id,
                'priority' => ActionPlanConstant::Priority_medium,
                'deadline_date' => Carbon::now()->addDays(3),
                'creator_id' => $apply->operator_id,
                'type' => ActionPlanConstant::TYPE_Financial,
                'description' =>  'قسط دوم',
            ];
        } else if($apply->visa_id == 6 && $apply->contract_package_id == 46 && $apply->label_id == 138){
            //قسط دوم
            $arr = [
                'apply_id' => $apply->id,
                'client_id' => $apply->user_id,
                'priority' => ActionPlanConstant::Priority_medium,
                'deadline_date' => Carbon::now()->addDays(3),
                'creator_id' => $apply->operator_id,
                'type' => ActionPlanConstant::TYPE_Financial,
                'description' =>  'قسط دوم',
            ];
        } else if($apply->visa_id == 6 && $apply->contract_package_id != 30 && $apply->label_id == 362){
            //قسط 3
            $arr = [
                'apply_id' => $apply->id,
                'client_id' => $apply->user_id,
                'priority' => ActionPlanConstant::Priority_medium,
                'deadline_date' => Carbon::now()->addDays(3),
                'creator_id' => $apply->operator_id,
                'type' => ActionPlanConstant::TYPE_Financial,
                'description' =>  'قسط سوم',
            ];
        } else if($apply->visa_id == 6 && $apply->contract_package_id == 30 && $apply->label_id == 138){
            //قسط 3
            $arr = [
                'apply_id' => $apply->id,
                'client_id' => $apply->user_id,
                'priority' => ActionPlanConstant::Priority_medium,
                'deadline_date' => Carbon::now()->addDays(3),
                'creator_id' => $apply->operator_id,
                'type' => ActionPlanConstant::TYPE_Financial,
                'description' =>  'قسط سوم',
            ];
        } else if($apply->visa_id == 6 && $apply->contract_package_id != 46 && $apply->label_id == 146){
            //قسط 4
            $arr = [
                'apply_id' => $apply->id,
                'client_id' => $apply->user_id,
                'priority' => ActionPlanConstant::Priority_medium,
                'deadline_date' => Carbon::now()->addDays(3),
                'creator_id' => $apply->operator_id,
                'type' => ActionPlanConstant::TYPE_Financial,
                'description' =>  'قسط چهارم',
            ];

        }

        if(!empty($arr)){
            $actionPlan = ActionPlan::create($arr);
            $actionPlan->refresh();

            ActionPlanUser::insert([
                'action_plan_id' => $actionPlan->id,
                'user_id' => $apply->operator_id,
                'type' => 'creator',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
                                   ]);

            ActionPlanUser::insert([
                'action_plan_id' => $actionPlan->id,
                'user_id' => 771,
                'type' => 'assignee',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
                                   ]);


            ActionPlanNotification::insert(
                [
                    'action_plan_id' => $actionPlan->id,
                    'user_id' => 771,
                    'action_plan_user_id' => $apply->user_id,
                    'operator_id' => $apply->operator_id,
                    'is_read' => 0,
                    'type' => 'new_action_plan',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now()
                ]
            );



        }
        return true;
    }

    private function returnEndDate($label_id,$step_duration_by_apply){
        $label =  Label::query()->where([
            'id'=>$label_id
        ])->first();
        $step_duration= $label->step_duration != 0 ? $label->step_duration : $step_duration_by_apply;
        $dd = Carbon::today()->addDays($step_duration);
        return $dd;
    }
    private function returnFinalEndDate($end_date,$extends_days){
        $extends_days = (int) $extends_days;
        $dd = Carbon::parse($end_date)->addDays($extends_days)->format('Y-m-d');
        return $dd;
    }


    private function CheckSurvey($apply_id){
        //check survey
        $apply = Apply::query()->where(['id'=>$apply_id])->first();
        if($apply){
            $label_ID = $apply->label_id;
            $visa_ID = $apply->visa_id;
            $user_ID = $apply->user_id;
            $SurveyArr = [];
            //check survey list by visa  or visa & label
            $surveysByVisaAndLabel = Survey::query()
                ->where(['visa_id'=>$visa_ID,'label_id'=>$label_ID,'is_for_visa'=>0])
                ->get();
            if($surveysByVisaAndLabel){
                foreach ($surveysByVisaAndLabel  as $sur_visa_label){
                    //check is complete before ?
                    $check = ApplySurvey::query()->where(['survey_id'=>$sur_visa_label->id,'user_id'=>$user_ID])->first();
                    if(!$check){
                        array_push($SurveyArr,['id'=>$sur_visa_label->id,'title',$sur_visa_label->title]);
                    }
                }
            }

            $surveysByVisa = Survey::query()
                ->where(['visa_id'=>$visa_ID,'is_for_visa'=>1])
                ->get();
            if($surveysByVisa){
                foreach ($surveysByVisa  as $sur_visa){
                    //check is complete before ?
                    $check = ApplySurvey::query()->where(['survey_id'=>$sur_visa->id,'user_id'=>$user_ID])->first();
                    if(!$check){
                        array_push($SurveyArr,['id'=>$sur_visa->id,'title',$sur_visa->title]);
                    }
                }
            }

            if (!empty($SurveyArr)){
                $title = 'لطفا وارد پیک‌مپ خود شوید و در نظرسنجی ویزاپیک شرکت کنید.';
                $description = '';
                $url = 'app.visapickmap.com';

                $UserTokens = DB::table('personal_access_tokens')
                    ->where(['tokenable_type' => 'App\Models\User', 'tokenable_id' => $user_ID])
                    ->whereNotNull('notification_token')
                    ->pluck('notification_token')
                    ->toArray();
                if (!empty($UserTokens)) {
                    Notification::sendNow(null, new FirebaseNotification($UserTokens, $title, $description));
                }

                $user = User::query()->where(['id'=>$user_ID])->first();
                if($user){
                    $mobile = $user->mobile;
                    if($mobile){
                        $FarazSMS = new FarazSMS;
                        $FarazSMS->SendByPattern(
                            [$mobile],
                            'SurveyVisaPick',
                            ['user_name'=>(string) $user->first_name]
                        );
                    }
                }

            }

        }



    }


}
