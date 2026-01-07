<?php

namespace App\Http\Controllers\Api\Panel\V3;

use App\Constants\TicketConstant;
use App\Http\Controllers\Controller;
use App\Http\Controllers\VisaPickWebPushNotification;
use App\Http\Requests\Api\Panel\V3\Ticket\TicketMessageStoreRequest;
use App\Http\Resources\Panel\V3\TicketMessageResource;
use App\Http\Requests\Api\Panel\V3\Ticket\StoreRequest;
use App\Models\Apply;
use App\Models\FileNote;
use App\Models\Ticket;
use App\Models\TicketAssign;
use App\Models\TicketMessage;
use App\Models\User;
use App\Models\UserDeviceToken;
use App\Notifications\AccountApproved;
use App\Notifications\FirebaseNotification;
use App\Notifications\FirebaseWebPanelNotification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

//use Minishlink\WebPush\WebPush;
//use Minishlink\WebPush\Subscription;
use Notification;

class PushNotificationController extends Controller
{

    protected $feature = 'push-notification';

    public function __construct()
    {
        $this->middleware('auth:sanctum');
        parent::__construct();
    }


    public function store(Request $request)
    {
        $validate = $request->validate([
            'subject' => 'required|string|max:199',
            'content' => 'required|string|max:1000'
        ]);

        $ticket_title = $request->get('subject');
        $ticket_description = $request->get('content');
        $ticket_url = 'https://visapick.com';
        $user_ids = UserDeviceToken::query()->where(['user_id' => 8])->pluck('token')->toArray();
        VisaPickWebPushNotification::Push($ticket_title, $ticket_description, $ticket_url, $user_ids);
        return success_true(1);
    }
}
