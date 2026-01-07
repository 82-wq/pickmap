<?php

namespace App\Http\Controllers\Api\Application\V3;

use App\Constants\ApplyConstant;
use App\Constants\SuccessWayConstant;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Application\V3\UserSuccessWay\StoreRequest;
use App\Http\Requests\Api\Application\V3\UserSuccessWay\UpdateRequest;
use App\Http\Resources\Application\V3\SuccessWay\SuccessWayStepResource;
use App\Http\Resources\Application\V3\SuccessWay\UserSuccessWayResource;
use App\Http\Resources\Application\V3\SuccessWay\UserSuccessWayStepResource;
use App\Http\Resources\Panel\V3\SuccessWayCategoryResource;
use App\Models\Apply;
use App\Models\SuccessWay;
use App\Models\SuccessWayCategory;
use App\Models\SuccessWayStep;
use App\Models\UserSuccessWay;
use App\Models\UserSuccessWayStep;
use Carbon\Carbon;
use Illuminate\Http\Request;

class UserSuccessWayStepController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function update($id, Request $request)
    {
        $request->validate([
                               'apply_id' => 'required|exists:applies,id',
                               'self_target_id' => 'nullable|exists:success_way_categories,id',
                               'reward_id' => 'nullable|exists:success_way_categories,id',
                               'self_target_description' =>  'nullable|string|max:255',
                               'reward_description' => 'nullable|string|max:255',
                           ]);
        //check
        $user = auth()->user();
        $apply = Apply::query()
            ->where(['user_id' => $user->id, 'id' => $request->get('apply_id')])
            ->firstOrFail();


        $UserSuccessWay = UserSuccessWay::query()
            ->where(['user_id' => $user->id, 'apply_id' => $apply->id])
            ->whereNull('finished_at')
            ->firstOrFail();


        $userStep = UserSuccessWayStep::query()
            ->where(['user_success_ways_id' => $UserSuccessWay->id, 'id' => $id])
            ->firstOrFail();

        if ($userStep->status == 'DONE') {
            return success_false(['error' => ['شما قبلا این مرحله رو انجام داید!']]);
        }
        $userStep->update(
            [
                'self_target_id' => $request->get('self_target_id') ?: $userStep->self_target_id,
                'reward_id' => $request->get('reward_id') ?: $userStep->reward_id,
                'self_target_description' => $request->get('self_target_description') ?: $userStep->self_target_description,
                'reward_description' => $request->get('reward_description') ?: $userStep->reward_description,
                'status' => 'DONE',
            ]
        );
        $userStep->refresh();

        return success_true(UserSuccessWayStepResource::make($userStep));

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
