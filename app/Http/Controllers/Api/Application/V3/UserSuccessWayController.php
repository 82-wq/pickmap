<?php

namespace App\Http\Controllers\Api\Application\V3;

use App\Constants\ApplyConstant;
use App\Constants\SuccessWayConstant;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Application\V3\UserSuccessWay\StoreRequest;
use App\Http\Requests\Api\Application\V3\UserSuccessWay\UpdateRequest;
use App\Http\Resources\Application\V3\SuccessWay\SuccessWayStepResource;
use App\Http\Resources\Application\V3\SuccessWay\SuccessWayStepRoadMapResource;
use App\Http\Resources\Application\V3\SuccessWay\UserSuccessWayResource;
use App\Http\Resources\Application\V3\SuccessWay\UserSuccessWayStepResource;
use App\Http\Resources\Panel\V3\SuccessWayCategoryResource;
use App\Models\Apply;
use App\Models\SuccessWay;
use App\Models\SuccessWayCategory;
use App\Models\SuccessWayStep;
use App\Models\SuccessWayStepRoadMap;
use App\Models\UserSuccessWay;
use App\Models\UserSuccessWayStep;
use Carbon\Carbon;
use Illuminate\Http\Request;

class UserSuccessWayController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function index(Request $request)
    {
        $user = $request->user();
        $apply = Apply::query()->where(['id' => $request->get('apply_id')])->firstOrFail();

        //find User Success Way With Step Or only return Steps
        $UserSuccessWay = UserSuccessWay::query()
            ->where(['user_id' => $user->id, 'apply_id' => $apply->id])
            ->first();
        $defaultSuccessWay = null;
        if ($UserSuccessWay) {
            $user_success_way_steps = UserSuccessWayStep::query()
                ->where(['user_success_ways_id' => $UserSuccessWay->id])
                ->get();
            $success_way_steps = SuccessWayStep::query()
                ->where(['success_ways_id' => $UserSuccessWay->success_ways_id])
                ->get();
        } else {
            $defaultSuccessWay = SuccessWay::query()
                ->where(['visa_id' => $apply->visa_id])
                ->first();

            $success_way_steps = SuccessWayStep::query()->where(['success_ways_id' => $defaultSuccessWay->id])->get();
        }

        $defaultSuccessWayRoadMap = SuccessWay::query()->where(['visa_id' => $apply->visa_id])->first();
        $roadMaps = [];
        if($defaultSuccessWayRoadMap){
            $successWayStepsIDs = SuccessWayStep::query()->where(['success_ways_id' => $defaultSuccessWayRoadMap->id])->get();
            if($successWayStepsIDs){
                foreach ($successWayStepsIDs as $stepItem){
                    $roadMapsNew = SuccessWayStepRoadMap::query()->where('success_way_steps_id',$stepItem->id)->orderBy('position')->get();
                    $roadMaps[] = [
                        'success_way_step' => [
                            'id' => $stepItem->id,
                            'name' =>$stepItem->name,
                        ],
                        'success_way_step_roadmap' => SuccessWayStepRoadMapResource::collection($roadMapsNew)
                    ];
                }
            }
        }



        $selfTarget = SuccessWayCategory::query()
            ->where(['type' => SuccessWayConstant::SuccessWayCategory_TYPE_target])
            ->whereNull('parent_id')
            ->whereNull('deleted_at')
            ->with(['children' => function ($query) {
                $query->with(['children']);
            }])
            ->first();

        $reward = SuccessWayCategory::query()
            ->where(['type' => SuccessWayConstant::SuccessWayCategory_TYPE_reward])
            ->whereNull('parent_id')
            ->whereNull('deleted_at')
            ->with(['children' => function ($query) {
                $query->with(['children']);
            }])
            ->first();

        $return = [
            'self_target' => $selfTarget,
            'reward' => $reward,

            'user_success_way' =>
                !empty($UserSuccessWay)
                    ? UserSuccessWayResource::make($UserSuccessWay)
                    : null,

//UserSuccessWayStepResource::collection($user_success_way_steps)
            'user_success_way_steps' => isset($user_success_way_steps) && !empty($user_success_way_steps)
                ? $this->generateUserSuccessWaySteps($user_success_way_steps,$UserSuccessWay)
                : null,


            'default_success_way' =>   !empty($defaultSuccessWay) ? UserSuccessWayResource::make($defaultSuccessWay) : null,
            'success_way_steps' => SuccessWayStepResource::collection($success_way_steps),

            'roadMaps' => $roadMaps,

        ];
        return success_true($return);
    }

    private function generateUserSuccessWaySteps($data,$UserSuccessWay)
    {
        $user_success_way_steps = [];
        if(!empty($data)) {
            // 61 = کمک به خیریه‌ها
            $main_self_target = $UserSuccessWay->self_target_id;
            // 67 = لذت‌های ساده روزمره
            $main_reward_id = $UserSuccessWay->reward_id;

//            dd($main_self_target,$main_reward_id);
            foreach ($data as $step) {
                if($step->reward_id){
                    $reward_find = SuccessWayCategory::query()
                        ->whereNull('deleted_at')
                        ->where([
                            'type' => SuccessWayConstant::SuccessWayCategory_TYPE_reward,
                            'parent_id' => $step->reward_id,
                            'for_step' => $step->successWayStep->position,
                        ])->first();
                }else{
                    $reward_find = SuccessWayCategory::query()
                        ->whereNull('deleted_at')
                        ->where([
                            'type' => SuccessWayConstant::SuccessWayCategory_TYPE_reward,
                            'parent_id' => $main_reward_id,
                            'for_step' => $step->successWayStep->position,
                        ])->first();
                }

                if($step->self_target_id){
                    $self_target_find = SuccessWayCategory::query()
                        ->whereNull('deleted_at')
                        ->where([
                            'type' => SuccessWayConstant::SuccessWayCategory_TYPE_target,
                            'parent_id' => $step->self_target_id,
                            'for_step' => $step->successWayStep->position,
                        ])->first();
                }else{
                    $self_target_find = SuccessWayCategory::query()
                        ->whereNull('deleted_at')
                        ->where([
                            'type' => SuccessWayConstant::SuccessWayCategory_TYPE_target,
                            'parent_id' => $main_self_target,
                            'for_step' => $step->successWayStep->position,
                        ])->first();
                }


                $user_success_way_steps[] = [
                    'id' => $step->id,
                    'user_success_ways_id' => $step->user_success_ways_id,
                    'success_way_steps_id' => $step->success_way_steps_id,
                    'success_way_step' => [
                        'id' => $step->successWayStep->id,
                        'name' => $step->successWayStep->name,
                        'description' => $step->successWayStep->description,
                        'position' => $step->successWayStep->position,
                        'image_url' => $step->successWayStep->image_url,
                    ],

                    'reward' => !empty($reward_find) ? $reward_find : null,
                    'reward_id' => $step->reward_id,
                    'reward_description' => $step->reward_description,
                    'short_reward_description' => shortText($step->reward_description,50),

                    'self_target_id' => $step->self_target_id,
                    'self_target' => !empty($self_target_find) ? $self_target_find : null,
//                    'self_target' => !empty($step->selfTarget) ? $step->selfTarget : null,
                    'self_target_description' => $step->self_target_description,
                    'short_self_target_description' => shortText($step->self_target_description,50),

                    'status' => $step->status,
                    'status_translation' => __($step->status),

                ];
            }
        }
        return $user_success_way_steps;
    }

    public function show($id, Request $request)
    {
        $apply_id = $request->get('apply_id');
        if (empty($apply_id)) {
            return success_false(['error' => ['apply_id is required']]);
        }
        $user = auth()->user();
        $UserSuccessWay = UserSuccessWay::query()
            ->where(['user_id' => $user->id, 'apply_id' => $apply_id, 'success_ways_id' => $id])
            ->firstOrFail();
        return success_true(UserSuccessWayResource::make($UserSuccessWay));
    }

    public function store(StoreRequest $request)
    {
        //check
        $user = auth()->user();
        $apply = Apply::query()
            ->where(
                [
                    'id' => $request->get('apply_id'),
                    'user_id' => $user->id,
                    'status' => ApplyConstant::Status_In_progress,
                ]
            )->firstOrFail();

        $UserSuccessWay = UserSuccessWay::query()
            ->where(['user_id' => $user->id, 'apply_id' => $apply->id, 'success_ways_id' => $request->get('success_ways_id')])
            ->first();

        if (empty($UserSuccessWay)) {
            $UserSuccessWay = UserSuccessWay::create(
                [
                    'user_id' => $user->id,
                    'apply_id' => $apply->id,
                    'success_ways_id' => $request->get('success_ways_id'),
                    'started_at' => Carbon::now(),
                    'self_target_id' => $request->get('self_target_id'),
                    'reward_id' => $request->get('reward_id'),
                ]
            );
            $UserSuccessWay->refresh();


            //get success way
            $successWay = SuccessWay::query()->where(['id' => $request->get('success_ways_id')])->firstOrFail();
            $successWayStep = SuccessWayStep::query()->where(['success_ways_id' => $successWay->id])->get();

            if(sizeof($successWayStep) > 0){
                foreach ($successWayStep as $stepItem) {
                    UserSuccessWayStep::create(
                        [
                            'user_success_ways_id' => $UserSuccessWay->id,
                            'success_way_steps_id' => $stepItem->id,
                            'self_target_id' => null,
                            'reward_id' => null,
                            'self_target_description' => null,
                            'reward_description' => null,
                            'status' => 'TODO',
                        ]
                    );
                }
            }
        }

        return success_true(UserSuccessWayResource::make($UserSuccessWay));
    }

    public function update($id, UpdateRequest $request)
    {
        //check
        $user = auth()->user();
        $UserSuccessWay = UserSuccessWay::query()
            ->where(['user_id' => $user->id, 'id' => $id])
            ->firstOrFail();
        $UserSuccessWay->self_target_id = $request->get('self_target_id', $UserSuccessWay->self_target_id);
        $UserSuccessWay->reward_id = $request->get('reward_id', $UserSuccessWay->reward_id);
        $UserSuccessWay->save();
        $UserSuccessWay->refresh();
        return success_true(UserSuccessWayResource::make($UserSuccessWay));
    }


    public function destroy($id)
    {
        $user = auth()->user();
        $UserSuccessWay = UserSuccessWay::query()
            ->where(['user_id' => $user->id, 'id' => $id])
            ->firstOrFail();
        if (empty($UserSuccessWay->finished_at))
            $UserSuccessWay->update(['finished_at' => Carbon::now()]);

        return success_true(UserSuccessWayResource::make($UserSuccessWay));
    }

}
