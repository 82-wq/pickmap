<?php

namespace App\Http\Controllers\Api\Panel\V1;

use App\Constants\ActionPlanConstant;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Panel\V1\ActionPlan\DestroyRequest;
use App\Http\Requests\Api\Panel\V1\ActionPlan\IndexRequest;
use App\Http\Requests\Api\Panel\V1\ActionPlan\StoreRequest;
use App\Http\Requests\Api\Panel\V1\ActionPlan\UpdateRequest;
use App\Http\Resources\Panel\V1\ActionPlanResource;
use App\Models\ActionPlan;
use App\Models\ActionPlanNotification;
use App\Models\Apply;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ActionPlanController extends Controller
{
    protected $feature = 'action_plan';

    public function __construct()
    {
        $this->middleware('auth:sanctum');
        parent::__construct();
    }

    public function index(IndexRequest $request)
    {
        // get requests
        $order = $request->order;
        $dir = $request->dir;
        $search = $request->search;
        $clientId = $request->client_id;
        $applyId = $request->apply_id;
        $actionStatus = $request->action_status;
        $creatorId = $request->creator_id;
        $assigneeId = $request->assignee_id;
        $priority = $request->priority;
        $type = $request->type;
        $visa_id = $request->visa_id;
        if(!empty($visa_id)){
            $applyIdsInVisa = Apply::query()->where(['visa_id'=>$visa_id])->pluck('id');
        }
        // $order is column for sorting by that, and make it like (action plans.id)
        $order = (new ActionPlan)->getTable().'.'.$order;

        $actionPlans = ActionPlan::orderBy($order, $dir);

        // creator_id
        if($creatorId) {
            $actionPlans->where('creator_id', $creatorId);
        }

        // assignee_id
        if ($assigneeId) {
//            $actionPlans->whereHas('users', function ($q) use ($assigneeId) {
////                $q->where([['type', 'assignee'], ['user_id', $assigneeId]]);
//                $q->where(['type'=>'assignee','user_id'=>$assigneeId]);
//            });
            $actionPlans->whereHas('actionPlanUser', function ($q) use ($assigneeId) {
                $q->where(['type'=>'assignee','user_id'=>$assigneeId]);
            });
        }

        // priority
        if($priority) {
            $actionPlans->where('priority', $priority);
        }

        // client
        if($clientId) {
            $actionPlans->where('client_id', $clientId);
        }

        if($visa_id){
            $actionPlans->whereIn('apply_id', $applyIdsInVisa);
        }else if($applyId) {
            $actionPlans->where('apply_id', $applyId);
        }
        // type
        if($type) {
            $actionPlans->where('action_plans.type', $type);
        }
        // set limit
        $limit = $request->limit?:10;
        if(!in_array($limit, [10,20,50,100,200])){
            $limit = 10;
        }

        // search description OR tags
        if ($search) {
            $actionPlans = $actionPlans->where(function ($q) use ($search) {
                $q->where('description', 'LIKE', "%$search%")
                    ->orWhereJsonContains('tags', $search);
            });
        }

        // action_status: complete, process,reject, not_finished_deadline_passed, finished_deadline_passed
        if (isset($actionStatus)) {
            if($actionStatus === ActionPlanConstant::Status_Not_Finished_Deadline_Passed) {
                $actionPlans->whereNull('completed_at')->where('deadline_date', '<', Carbon::now());
            }
            elseif($actionStatus === ActionPlanConstant::Status_Finished_Deadline_Passed) {
                $actionPlans->whereColumn('completed_at', '>', 'deadline_date');
            }
            elseif($actionStatus === ActionPlanConstant::Status_Complete) {
                $actionPlans->whereColumn('completed_at', '<=', 'deadline_date');
            }
            elseif($actionStatus === ActionPlanConstant::Status_Reject) {
                $actionPlans->whereNotNull('rejected_at');
            }
            elseif($actionStatus === ActionPlanConstant::Status_Process) {
                $actionPlans->whereNull('completed_at')
                    ->where('deadline_date', '!=', null);
//                    ->where('deadline_date', '!=', Carbon::now()->format('Y-m-d'));
//                    ->orWhere('deadline_date', '<', Carbon::now()->format('Y-m-d'));
            }
            elseif($actionStatus === ActionPlanConstant::STATUS_PASSED_DEADLINE) {
                $actionPlans->whereDate('deadline_date','<',now()->format('Y-m-d'));
            }
        }

        // Shows only the tasks of the currently logged in user
        //  11919 user_id آقای فریدنژاد
       if(! auth()->user()->isSuperAdmin){
           if(auth()->user()->id != 11911){
               $actionPlans->byUser(auth()->user()->id);
           }
       }


       return ActionPlanResource::collection($actionPlans->paginate($limit));
    }

    public function store(StoreRequest $request)
    {
        // create action plan
        $usersId = $request->usersId;
        $user = auth()->user();
        $actionPlan = ActionPlan::create(MagicQuery(ActionPlan::columns(), collect($request->validated()), collect(null)));

        // Remove creator from usersId when it exists
        if (($key = array_search($user->id, $usersId)) !== false) {
            unset($usersId[$key]);
        }

        // generate add_user Notification
        $notifications = $this->generateNotification($actionPlan, $usersId, null, 'add_user', $user);

        // generate create Notification
        $notification = $this->generateNotification($actionPlan, [$user->id], null, 'create', $user);

        // insert Notifications
        ActionPlanNotification::insert(array_merge($notifications, $notification));

        // add assignee users
        $actionPlan->users()->sync($usersId);

        // add creator user
        DB::table('action_plan_user')->insert([
            'action_plan_id' => $actionPlan->id, // action plan id
            'user_id' => $user->id, // creator id
            'type' => 'creator', // type
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);

        if ($request->hasFile('file')){
            $fileRequest =  $request->file('file');
            $url = $fileRequest->store('uploads/'.date("Ym"), ['disk' => 'uploads']);
            $actionPlan->update(['file'=>$url]);
        }

        $actionPlan->refresh();
        return success_true(new ActionPlanResource($actionPlan),__('created successfully'));
    }

    public function show($id)
    {
        $actionShow = $this->actionShow($id);
        return ['data' => new ActionPlanResource($actionShow['actionPlan']), 'notifications' => $actionShow['notifications']];
    }

    public function update(UpdateRequest $request)
    {
        $user = auth()->user();
        $actionPlan = ActionPlan::findOrFail($request->id);

        // Get users ID to detach & attach
        $oldUsersId = $actionPlan->users()->pluck('user_id')->toArray();
        $newUsersId = $request->usersId ? $request->usersId : [];
        $detachUsersId = array_diff($oldUsersId,$newUsersId);
        $attachUsersId = array_diff($newUsersId,$oldUsersId);
        $fixedUsers = array_diff($newUsersId,$attachUsersId);

        // remove creator from $detachUsersId
        if (($key = array_search($actionPlan->creator_id, $detachUsersId)) !== false) {
            unset($detachUsersId[$key]);

            // Add creatorId to send notification to fixed users
            array_push($fixedUsers, $actionPlan->creator_id);
        }

        // if it was not superAdmin
        if(!in_array('superAdmin', $user->roles->pluck('name')->toArray())) {
            if($actionPlan->creator_id !== $user->id) {
                return success_false([[__('No results found')]]);
            }
        }

        // actions
        $actionPlan->update(MagicQuery(ActionPlan::columns(), collect($request->validated()), collect($actionPlan)));
        $actionPlan->users()->detach($detachUsersId);
        $actionPlan->users()->attach($attachUsersId);

        // notifications ('Delete old notifications ...', should be before 'generate & store notifications')
        // Delete old notifications of detached users
        $actionPlan->notifications()->whereIn('user_id', $detachUsersId)->delete();
        // generate & store notifications
        if(!empty($detachUsersId) || !empty($attachUsersId)) {
            $notificationsDetach = [];
            $notificationsAttach = [];

            if(!empty($detachUsersId)) {
                // personal
                $NotificationsDetachUser = $this->generateNotification($actionPlan, $detachUsersId, null, 'remove_user', $user);
                // group
                $NotificationsDetachUsers = $this->generateNotification($actionPlan, $fixedUsers, $detachUsersId, 'remove_user', $user);
                // personal & group are merge
                $notificationsDetach = array_merge($NotificationsDetachUser, $NotificationsDetachUsers);
            }
            if(!empty($attachUsersId)) {
                // personal
                $NotificationsAttachUser = $this->generateNotification($actionPlan, $attachUsersId, null, 'add_user', $user);
                // group
                $NotificationsAttachUsers = $this->generateNotification($actionPlan, $fixedUsers, $attachUsersId, 'add_user', $user);
                // personal & group are merge
                $notificationsAttach = array_merge($NotificationsAttachUser, $NotificationsAttachUsers);
            }

            // notifications Attach & Detach are merge
            $notifications = array_merge($notificationsDetach, $notificationsAttach);
            ActionPlanNotification::insert($notifications);
        }

        $actionPlan->refresh();
        return success_true(new ActionPlanResource($actionPlan), __('updated successfully'));
    }

    public function destroy(DestroyRequest $request)
    {
        $actionPlan = ActionPlan::query()->where(['id'=>$request->id])->first();

        // if it was not superAdmin
        if(!in_array('superAdmin', auth()->user()->roles->pluck('name')->toArray())) {
            $issetCreator = $actionPlan->users()->wherePivot('type', 'creator')
                ->wherePivot('user_id', auth()->user()->id)
                ->first();

            if(!$issetCreator) {
                return success_false([[__('No results found')]]);
            }
        }

        // delete action_plans & action_plan_notifications & action_plan_user
        $actionPlan->users()->detach();
        $actionPlan->notifications()->delete();
        $actionPlan->delete();

        return success_true(null, __('deleted successfully'));
    }

    // generate system Notification
    private function generateNotification($actionPlan, $usersId, $actionPlanUsersId, $type, $user) {
        $notifications = [];
        $date = date("Y/m/d H:i:s");

        foreach ($usersId as $userId) {

            // set isRead=1 for creator
            if($user->id === $actionPlan->creator_id && $user->id == $userId) {
                $isRead = 1;
            } else {
                $isRead = 0;
            }

            if (!empty($actionPlanUsersId)) {
                foreach ($actionPlanUsersId as $actionPlanUserId) {
                    $notification = [
                        'action_plan_id' => $actionPlan->id,
                        'user_id' => $userId,
                        'action_plan_user_id' => $actionPlanUserId,
                        'type' => $type,
                        'is_read' => $isRead,
                        'operator_id' => $user->id,
                        'created_at' => $date,
                        'updated_at' => $date,
                    ];
                    array_push($notifications, $notification);
                }
            } else {
                $notification = [
                    'action_plan_id' => $actionPlan->id,
                    'user_id' => $userId,
                    'action_plan_user_id' => $userId,
                    'type' => $type,
                    'is_read' => $isRead,
                    'operator_id' => $user->id,
                    'created_at' => $date,
                    'updated_at' => $date
                ];
                array_push($notifications, $notification);
            }
        }

        return $notifications;
    }

    // get action Show
    public function actionShow($id) {
        $user = auth()->user();
        $actionPlan = ActionPlan::where('id', $id)
            ->with([
                'users' => function ($q) use ($id) {
                    $q->orderBy('pivot_updated_at', 'desc')
                        ->with(['notifications' => function ($query) use ($id) {
                            $query->where('action_plan_id', $id)
                                ->where('type', 'add_user')
                                ->whereColumn('user_id', '=', 'action_plan_user_id');
                        }]);
                }, 'client', 'completer', 'creator', 'apply'])
            ->firstOrfail();

        // check isset user in this action plan
        $userInActionPlan = $actionPlan->users()->wherePivot('user_id', $user->id)->first();
        $myNotifications = [];
        $creatorNotifications = [];
        if(isset($userInActionPlan)) {
            // update is_read my Notifications
            $this->updateNotifications($id);

            $myNotifications = $actionPlan->notifications()
                ->with(['actionPlan', 'actionPlanUser', 'operator'])
                ->where('user_id', $user->id)
                ->latest('id');

            if($user->id !== $actionPlan->creator_id) {
                // get oldest my notification
                $oldNotificationId = $actionPlan->notifications()
                    ->where([['user_id', $user->id], ['type', '!=', 'remove_user']])
                    ->oldest('id')
                    ->first();

                // get all my_notifications after oldest my_notification
                $myNotifications = $myNotifications->where('id', '>=', $oldNotificationId->id)->get();

                // get some creator_user notifications
                $creatorNotifications = ActionPlanNotification::where([
                    ['id', '<', $oldNotificationId->id],
                    ['user_id', $actionPlan->creator_id],
                    ['action_plan_id', $id]
                ])->latest('id')
                    ->with(['actionPlan', 'actionPlanUser', 'operator'])
                    ->get();
            } else {
                // get all creator_user notifications
                $myNotifications = $myNotifications->get();
            }
        } else {
            // get all creator_user notifications
            $creatorNotifications = ActionPlanNotification::where([
                ['user_id', $actionPlan->creator_id],
                ['action_plan_id', $id]
            ])->latest('id')
                ->with(['actionPlan', 'actionPlanUser', 'operator'])
                ->get();
        }

        // merge notifications
        $notifications = array_merge(
            ActionPlanNotification::generateNotificationMessages($myNotifications),
            ActionPlanNotification::generateNotificationMessages($creatorNotifications)
        );

        return [
            'actionPlan' => $actionPlan,
            'notifications' => $notifications
        ];
    }

    // notifications were read
    private function updateNotifications ($actionPlanId) {
        ActionPlanNotification::where([
            ['action_plan_id', $actionPlanId],
            ['user_id', auth()->user()->id],
            ['is_read', 0]
        ])->update(['is_read' => 1]);
    }

}
