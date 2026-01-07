<?php

namespace App\Http\Controllers\Api\Panel\V3;

use App\Constants\TicketConstant;
use App\Http\Controllers\Controller;
use App\Http\Controllers\VisaPickWebPushNotification;
use App\Http\Resources\Panel\V3\TicketMessageResource;
use App\Http\Resources\Panel\V3\TicketResource;
use App\Http\Requests\Api\Panel\V3\Ticket\StoreRequest;
use App\Http\Resources\Panel\V3\UserNotificationResource;
use App\Models\Apply;
use App\Models\Ticket;
use App\Models\TicketAssign;
use App\Models\TicketMessage;
use App\Models\User;
use App\Models\UserNotifications;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class UserNotificationController extends Controller
{

//    protected $feature = 'user-notifications';

    public function __construct()
    {
        $this->middleware('auth:sanctum');
        parent::__construct();
    }

    public function index(Request $request)
    {
        if ($request->has('topbar-counter') && $request->get('topbar-counter') == 1) {
            return $this->counUserNotificationUserId();
        }
        if ($request->has('read-all') && $request->get('read-all') == 1) {
            UserNotifications::query()->where(['user_id' => Auth::user()->id])->update(['is_read' => 1]);
            return success_true(true);
        }
        $list = UserNotifications::query()
            ->where(['user_id' => Auth::user()->id])
            ->orderBy($request->get('order_by_key', 'created_at'), $request->get('order_by_value', 'DESC'))
            ->orderBy('is_read', 'ASC')
            ->paginate($request->get('limit', 10));
        return UserNotificationResource::collection($list);
    }

    public function update($id, Request $request)
    {
        $validation = $request->validate(
            [
                'id' => 'required|int|exists:user_notifications,id'
            ]
        );
        $userNotification = UserNotifications::query()->where('id', $id)->firstOrFail();
        $userNotification->is_read = 1;
        $userNotification->save();
        return new UserNotificationResource($userNotification);
    }


    private function counUserNotificationUserId()
    {
        $userID = Auth::id();
        $count = UserNotifications::query()
            ->where(['user_id' => $userID, 'is_read' => 0])
            ->count();
        $UserNotifications = UserNotifications::query()
               ->where(['user_id' => Auth::user()->id])
               ->orderBy( 'created_at', 'DESC')
               ->orderBy( 'is_read', 'DESC')
               ->paginate(10);
        $return = [
            'count' => $count,
            'data' => UserNotificationResource::collection($UserNotifications)
       ];

        return success_true($return);
    }

}
