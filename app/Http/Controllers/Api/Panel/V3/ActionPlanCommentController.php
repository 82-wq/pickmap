<?php

namespace App\Http\Controllers\Api\Panel\V3;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Panel\V3\ActionPlanComment\DestroyRequest;
use App\Http\Requests\Api\Panel\V3\ActionPlanComment\StoreRequest;
use App\Http\Resources\Panel\V3\ActionPlanCommentResource;
use App\Models\ActionPlan;
use App\Models\ActionPlanComment;
use App\Models\ActionPlanNotification;
use App\Models\ActionPlanUser;
use Illuminate\Http\Request;

class ActionPlanCommentController extends Controller
{
    protected $feature = 'action_plan';

    public function __construct()
    {
        $this->middleware('auth:sanctum');
        parent::__construct();
    }

    public function store(StoreRequest $request)
    {
        $request->merge(['content' => FixFroalaEditorContent($request->get('content'))]);
        $data = ActionPlanComment::create(MagicQuery(ActionPlanComment::columns(), $request, collect([])));
        $data->refresh();

        // generate notification
        $user = auth()->user();
       // $usersId = ActionPlan::find($request->action_plan_id)->users()->pluck('user_id')->toArray();
        $usersId2 = ActionPlanUser::query()->where('action_plan_id', $request->action_plan_id)->pluck('user_id')->toArray();
        $notifications = $this->generateNotification($request->action_plan_id, $usersId2, 'comment', $user);
        ActionPlanNotification::insert($notifications);

        return success_true(ActionPlanCommentResource::make($data), __('created successfully'));
    }

    public function destroy($id)
    {
        return success_false(['access denied!' => [__('access denied!')]]);
        $data = ActionPlanComment::findOrFail($id);
        if (auth()->id() == $data->user_id) {
            ActionPlanComment::destroy($data->id);
            return success_true(true, __('deleted successfully'));
        }

    }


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
