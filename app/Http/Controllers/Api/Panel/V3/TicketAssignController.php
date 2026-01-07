<?php

namespace App\Http\Controllers\Api\Panel\V3;

use App\Http\Controllers\Controller;
use App\Http\Controllers\VisaPickWebPushNotification;
use App\Http\Requests\Api\Panel\V3\TicketAssign\StoreRequest;
use App\Http\Resources\Panel\V3\TicketAssignResource;
use App\Models\Ticket;
use App\Models\TicketAssign;
use App\Models\UserNotifications;
use Http\Client\Exception;
use Illuminate\Http\Request;

class TicketAssignController extends Controller
{
    protected $feature = 'ticket-assign';

    public function __construct()
    {
        $this->middleware('auth:sanctum');
        parent::__construct();
    }

    public function store(StoreRequest $request)
    {
        //check row exists
        //        $check = TicketAssign::query()->where(['ticket_id'=>$request->get('ticket_id'),'to_user_id'=>$request->get('to_user_id')])->first();
        //        if($check){
        //            return success_true('','Ticket assigned before!');
        //        }

        TicketAssign::query()->updateOrInsert(
            [
                'ticket_id' => $request->get('ticket_id'),
                'from_user_id' => auth()->user()->id,
                'to_user_id' => $request->get('to_user_id'),
                'is_archive' => 0,
                'is_pin' => 0,
            ]
        );
        $ticket = Ticket::query()->where(['id' => $request->get('ticket_id')])->firstOrFail();
        $ticket_title = 'ارجاع تیکت جدید به شما';
        $ticket_description = 'ارجاع تیکت شماره: ' . $ticket->ticket_number;
        $ticket_url = $ticket->url;
        $user_ids = [$request->get('to_user_id')];
        UserNotifications::query()->insert(
            [
                'user_id' => $request->get('to_user_id'),
                'title' => $ticket_title,
                'content' => $ticket_description,
                'link' => $ticket_url,
            ]
        );
        VisaPickWebPushNotification::Push($ticket_title, $ticket_description, $ticket_url, $user_ids);
        return success_true('', 'Assign successfully');

    }

    public function show($id, Request $request)
    {
        // id = ticket ID
        $data = TicketAssign::query()
            ->where(['ticket_id' => $id])
            ->with(
                [
                    'from_user',
                    'to_user',
                ]
            )
            ->orderBy('created_at',$request->get('order_by','DESC'))->get();
        return success_true(TicketAssignResource::collection($data));
    }
}
