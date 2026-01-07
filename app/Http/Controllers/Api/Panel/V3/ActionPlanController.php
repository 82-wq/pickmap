<?php

namespace App\Http\Controllers\Api\Panel\V3;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Pkg\UploadFileController;
use App\Http\Requests\Api\Panel\V3\ActionPlan\DestroyRequest;
use App\Http\Requests\Api\Panel\V3\ActionPlan\StoreRequest;
use App\Http\Requests\Api\Panel\V3\ActionPlan\UpdateRequest;
use App\Http\Resources\Panel\V3\ActionPlanListResource;
use App\Http\Resources\Panel\V3\ActionPlanResource;
use App\Models\ActionPlan;
use App\Models\ActionPlanFile;
use App\Models\ActionPlanNotification;
use App\Models\ActionPlanUser;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class ActionPlanController extends Controller
{
    protected $feature = 'action_plan';

    public function __construct()
    {
        $this->middleware('auth:sanctum');
        parent::__construct();
    }

    public function index(Request $request)
    {
//        $cacheKey = 'action_plans_' . md5(json_encode($request->all()));
//        $data = null;// Cache::get($cacheKey);
        $auth = auth()->user();
        $roles = $auth->roles->pluck('name')->toArray();
//        if ($data === null) {

            //        return $cacheKey;
//            $data = Cache::remember($cacheKey, 15, function () use ($request,$can_see_all_actionPlans) {
//                $userId = auth()->user()->id;
//                $actionPlanAssigneeToUser = ActionPlanUser::query()->where(['user_id' => $userId])->pluck('action_plan_id')->toArray();
                $data = ActionPlan::Filter($request);
                if ($request->has('search') && !empty($request->get('search')))
                    $data = ActionPlan::WhereLike($request->get('search'));

                if(!$request->has('apply_action_plan')){
                    if (!checkAccessAllApply()){
                        $ActionPlanIDs = ActionPlanUser::where('user_id', auth()->user()->id)->pluck('action_plan_id')->toArray();
                        $data = $data->whereIn('id', $ActionPlanIDs);
                        $data = $data->where('created_at', '>=', Carbon::now()->addMonths(-3));
                    }
                }



                $data = $data->orderBy($request->get('order_by_key', 'id'), $request->get('order_by_value', 'DESC'));
                if ($request->has('pagination') && !empty($request->get('pagination'))) {
                    $data =  $data->paginate($request->get('limit', 5));
                } else {
                    $data = $data->get();
                }
//            });
//        }
        return ActionPlanListResource::collection($data);
    }

    public function store(StoreRequest $request)
    {
        // create action plan
        $operatorsId = $request->get('operatorsId');
        $user = auth()->user();
        $actionPlan = ActionPlan::create(MagicQuery(ActionPlan::columns(), collect($request->validated()), collect(null)));


        // Remove creator from usersId when it exists
        if(in_array($user->id, $operatorsId)){

        }else{
            if (($key = array_search($user->id, $operatorsId)) !== false) {
                unset($operatorsId[$key]);
            }
        }



        // generate add_user Notification
        $notifications = $this->generateNotification($actionPlan, $operatorsId, null, 'new_action_plan', $user);

        // generate create Notification
        $notification = $this->generateNotification($actionPlan, [$user->id], null, 'create', $user);

        // insert Notifications
        ActionPlanNotification::insert(array_merge($notifications, $notification));

        // add assignee users
        $actionPlan->users()->sync($operatorsId);

        // add creator user
        DB::table('action_plan_user')->insert([
            'action_plan_id' => $actionPlan->id, // action plan id
            'user_id' => $user->id, // creator id
            'type' => 'creator', // type
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()]);

//        if ($request->hasFile('file')){
//            $upload = UploadFileController::upload($request->file('file'));
//            $actionPlan->update(['file'=>$upload ? $upload['url'] : null]);
//        }

        if ($request->has('file_number')) {
            $file_number = $request->get('file_number');
            if ($file_number > 0) {
                foreach ($request->file('file') as $key => $file) {
                    $file = UploadFileController::upload($file);

                    $actionPlan_file = new ActionPlanFile();
                    $actionPlan_file->action_plan_id = $actionPlan->id;
                    $actionPlan_file->user_id = auth()->id();
                    //$ticket_message_file->url = $file->store('uploads/ticket', ['disk' => 'uploads']);
                    $actionPlan_file->url = $file ? $file['url'] : null;
                    //$ticket_message_file->size = $file->getSize();
                    $actionPlan_file->size = $file ? $file['size'] : null;
                    //$ticket_message_file->name = shortText($file->getClientOriginalName()?:'',191);
                    $actionPlan_file->name = $file ? shortText($file['name']?:'',191) : null;
                    //$ticket_message_file->type = $this->FindFormat($file->getClientOriginalExtension());
                    $actionPlan_file->type = $file ? $this->FindFormat($file['type']) : null;
                    $actionPlan_file->save();

                }
            }
        }
        $actionPlan->refresh();
        return success_true(ActionPlanResource::make($actionPlan), __('created successfully'));
    }

    public function show($id, Request $request)
    {
        //current user login
        $user = auth()->user();

        //fetch action plan by id
        $actionPlan = ActionPlan::findOrFail($id);
        //check auth user exist in action plan
        // true || false
        $userInActionPlan = $actionPlan->users()->wherePivot('user_id', $user->id)->first();

        $myNotifications = [];
        $creatorNotifications = [];

        if ($userInActionPlan) {
            //update is_read from 0 to 1
            $this->ReadNotifications($actionPlan->id);

            //fetch all notification for auth
            $myNotifications = $actionPlan->notifications()
                ->with(['actionPlan', 'actionPlanUser', 'operator'])
                ->where('user_id', $user->id)
                ->latest('id');

            // check user is creator action plan or not
            if ($user->id !== $actionPlan->creator_id) {

                // get oldest my notification
                try{
                    $oldNotificationId = $actionPlan->notifications()
                        ->where([
                                    ['user_id', $user->id],
                                    ['type', '!=', 'remove_user']
                                ])
                        ->orderBy('id','DESC')
                        ->first();
                }catch (\Exception $e){
                    $oldNotificationId = null;
                }
                if($oldNotificationId){
                    // get all my_notifications after oldest my_notification
                    $myNotifications = $myNotifications->where('id', '>=', $oldNotificationId->id)->get();

                    // get some creator_user notifications
                    $creatorNotifications = ActionPlanNotification::where(
                        [
                            ['id', '<', $oldNotificationId->id],
                            ['user_id', $actionPlan->creator_id],
                            ['action_plan_id', $id]
                        ])->latest('id')
                        ->with(['actionPlan', 'actionPlanUser', 'operator'])
                        ->get();
                }


            } else {
                // get all creator_user notifications
                $myNotifications = $myNotifications->get();
            }

        }else {
            // get all creator_user notifications
            $creatorNotifications = ActionPlanNotification::where([
                ['user_id', $actionPlan->creator_id],
                ['action_plan_id', $id]])
                ->latest('id')
                ->with(['actionPlan', 'actionPlanUser', 'operator'])
                ->get();
        }

        // merge notifications
        $notifications = array_merge(
            ActionPlanNotification::generateNotificationMessages($myNotifications),
            ActionPlanNotification::generateNotificationMessages($creatorNotifications)
        );

        return success_true([
                                'actionPlan' =>  ActionPlanResource::make($actionPlan),
                                'notifications' => $notifications
                            ]);
    }


    public function update($id,UpdateRequest $request)
    {
        $user = auth()->user();
        $actionPlan = ActionPlan::findOrFail($id);


        // Get users ID to detach & attach $operatorsId = $request->get('operatorsId');
        $oldUsersId = $actionPlan->users()->pluck('user_id')->toArray();
        $newUsersId = $request->operatorsId ? $request->operatorsId : [];
        $detachUsersId = array_diff($oldUsersId,$newUsersId);
        $attachUsersId = array_diff($newUsersId,$oldUsersId);
        $fixedUsers = array_diff($newUsersId,$attachUsersId);



//        dd([
//            '$oldUsersId' =>$oldUsersId,
//            '$newUsersId' =>$newUsersId,
//            '$detachUsersId' =>$detachUsersId,
//            '$attachUsersId' =>$attachUsersId,
//            '$fixedUsers' =>$fixedUsers,
//        ]);
        // remove creator from $detachUsersId
        if (($key = array_search($actionPlan->creator_id, $detachUsersId)) !== false) {
//            unset($detachUsersId[$key]);
            // Add creatorId to send notification to fixed users
            array_push($fixedUsers, $actionPlan->creator_id);
        }


        //upload new files
        if ($request->has('file_number')) {
            $file_number = $request->get('file_number');
            if ($file_number > 0) {
                foreach ($request->file('file') as $key => $file) {
                    $file = UploadFileController::upload($file);

                    $actionPlan_file = new ActionPlanFile();
                    $actionPlan_file->action_plan_id = $actionPlan->id;
                    $actionPlan_file->user_id = auth()->id();
                    //$ticket_message_file->url = $file->store('uploads/ticket', ['disk' => 'uploads']);
                    $actionPlan_file->url = $file ? $file['url'] : null;
                    //$ticket_message_file->size = $file->getSize();
                    $actionPlan_file->size = $file ? $file['size'] : null;
                    //$ticket_message_file->name = shortText($file->getClientOriginalName()?:'',191);
                    $actionPlan_file->name = $file ? shortText($file['name']?:'',191) : null;
                    //$ticket_message_file->type = $this->FindFormat($file->getClientOriginalExtension());
                    $actionPlan_file->type = $file ? $this->FindFormat($file['type']) : null;
                    $actionPlan_file->save();

                }
            }
        }

//        dd([
//            '$oldUsersId' =>$oldUsersId,
//            '$newUsersId' =>$newUsersId,
//            '$detachUsersId' =>$detachUsersId,
//            '$attachUsersId' =>$attachUsersId,
//            '$fixedUsers' =>$fixedUsers,
//        ]);
        // if it was not superAdmin
        if(!in_array('superAdmin', $user->roles->pluck('name')->toArray())) {
            if($actionPlan->creator_id !== $user->id) {
                return success_false([[__('No results found')]]);
            }
        }

        // actions
        //$actionPlan->update(MagicQuery(ActionPlan::columns(), collect($request->validated()), collect($actionPlan)));
        $actionPlan->users()->detach($detachUsersId);
        $actionPlan->users()->attach($attachUsersId);

        // notifications ('Delete old notifications ...', should be before 'generate & store notifications')
        // Delete old notifications of detached users
        $actionPlan->notifications()->whereIn('user_id', $newUsersId)->delete();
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
        return success_true(ActionPlanResource::make($actionPlan), __('updated successfully'));
    }
    public function destroy(DestroyRequest $request)
    {
        $actionPlan = ActionPlan::query()->where(['id' => $request->id])->first();

        // if it was not superAdmin
        if (in_array('superAdmin', auth()->user()->roles->pluck('name')->toArray())) {
            $issetCreator = $actionPlan->users()->wherePivot('type', 'creator')
                ->wherePivot('user_id', auth()->user()->id)
                ->first();

            if (!$issetCreator) {
                return success_false([[__('No results found')]]);
            }
            // delete action_plans & action_plan_notifications & action_plan_user
            $actionPlan->users()->detach();
            $actionPlan->notifications()->delete();
            $actionPlan->delete();

            return success_true(null, __('deleted successfully'));
        }

        return success_false(['error'=>[__("Access denied!")]]);
    }


    private function ReadNotifications($actionPlanId)
    {
        return ActionPlanNotification::where(
            [
                'action_plan_id' => $actionPlanId, // id action plane
                'user_id' => auth()->user()->id, // id auth user or assigned user
                'is_read' => 0 // is read or not
            ]
        )->update(['is_read' => 1]);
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


    private function FindFormat($format)
    {
        if ($format == 'pdf') {
            $format = 'pdf';
        } else if ($format == 'jpg' || $format == 'png' || $format == 'jpeg') {
            $format = 'image';
        } else if ($format == 'mp4' || $format == 'avi' || $format == 'wav' || $format == 'mpeg') {
            $format = 'video';
        } else if ($format == 'mp3' || $format == 'MP3') {
            $format = 'mp3';
        } else{
            $format = 'doc';
        }
        return $format;
    }
}
