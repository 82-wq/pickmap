<?php

namespace App\Http\Controllers\Api\Panel\V3;

use App\Constants\ActionPlanConstant;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Panel\V3\ActionPlan\UpdateActionRequest;
use App\Http\Requests\Api\Panel\V3\ActionPlan\UpdateCommentRequest;
use App\Http\Resources\Panel\V3\ActionPlanResource;
use App\Http\Resources\Panel\V3\ActionPlanTopbarNotificationResource;
use App\Models\ActionPlan;
use App\Models\ActionPlanFile;
use App\Models\ActionPlanNotification;

class ActionPlanSettingController extends Controller
{

    protected $feature = 'action_plan';

    public function __construct()
    {
        $this->middleware('auth:sanctum');
        parent::__construct();
    }

    public function destroyActionPlanFile($id)
    {
        $file = ActionPlanFile::find($id);
        if($file->user_id == auth()->id()){
            $del = ActionPlanFile::find($id)->delete();
            return success_true($del);
        }
        return success_false(['access'=>['access denied! you can`t remove this file. only creator can remove file!']]);
    }

    public function updateComment (UpdateCommentRequest $request) {
        $user = auth()->user();
        $userActionPlans = $user->actionPlans()->wherePivot('action_plan_id', $request->action_plan_id);

        // check isset user in this action plan
        if(!$userActionPlans->first()) {
            return success_false(__('Nothing found'));
        }
        $userActionPlans->sync([$request->action_plan_id => ['comment' => $request->comment]]);

        // generate notification
        $usersId = ActionPlan::find($request->action_plan_id)->users()->pluck('user_id')->toArray();
        $notifications = $this->generateNotification($request->action_plan_id, $usersId, 'comment', $user);
        ActionPlanNotification::insert($notifications);

        // get action Show
//        $ActionPlanController = new ActionPlanController;
//        $actionShow = $ActionPlanController->actionShow($request->action_plan_id);
        return success_true(true,__('updated successfully'));
//        return success_true([
//            //'data' => new ActionPlanResource($actionShow['actionPlan']),
//            //'notifications' => $actionShow['notifications']
//        ], __('updated successfully'));
    }

    public function updateCompleted (UpdateActionRequest $request) {
        $user = auth()->user();
        $action = $user->actionPlans()->wherePivot('action_plan_id', $request->id)->first();
        if(!$action) {
            return success_false(__('Nothing found'));
        }

        if($request->type == ActionPlanConstant::Status_Complete){
            $action->completed_at = date("Y/m/d H:i:s");
            $action->completer_id = $user->id;
            $type = 'complete';
        }elseif ($request->type == ActionPlanConstant::Status_Reject){
            $action->rejected_at = date("Y/m/d H:i:s");
            $action->rejected_id = $user->id;
            $type = 'reject';
        }else {
            $action->completed_at = null;
            $action->completer_id = null;
            $type = 'incomplete';
        }
        $action->save();

        // generate notification
        $usersId = $action->users()->pluck('user_id')->toArray();
        $notifications = $this->generateNotification($action->id, $usersId, $type, $user);
        ActionPlanNotification::insert($notifications);

        // get action Show
//        $ActionPlanController = new ActionPlanController;
//        $actionShow = $ActionPlanController->actionPlanShow($request->id);

        return success_true(true, __('updated successfully'));
    }

    public function updateNotification () {
        ActionPlanNotification::where([
            ['id', request()->id],
            ['user_id', auth()->user()->id],
            ['is_read', 0],
        ])->update(['is_read' => 1]);

        return success_true([],__('updated successfully'));
    }

    public function getToolbarNotifications  () {
        $notifications = ActionPlanNotification::query()
            ->where(['user_id'=>auth()->user()->id, 'is_read'=>0])
            ->with(['operator', 'actionPlan', 'actionPlanUser'])
            ->orderBy('id','DESC')
            ->get();

        return success_true([
            'total' => $notifications->count(),
            'notifications' => ActionPlanTopbarNotificationResource::collection($notifications),
            //'notifications' => ActionPlanNotification::generateToolbarNotifications($notifications->getCollection())
        ],__('updated successfully'));
    }

    // generate system Notification
    private function generateNotification($actionPlanId, $usersId, $type, $user) {
        $notifications = [];
        $date = date("Y/m/d H:i:s");

        foreach ($usersId as $userId) {
            // set isRead=1 for creator
            if($user->id == $userId) {
                $isRead = 1;
            } else {
                $isRead = 0;
            }

            $notification = [
                'action_plan_id' => $actionPlanId,
                'user_id' => $userId,
                'action_plan_user_id' => $user->id,
                'type' => $type,
                'is_read' => $isRead,
                'operator_id' => null,
                'created_at' => $date,
                'updated_at' => $date
            ];
            array_push($notifications, $notification);
        }

        return $notifications;
    }


}
