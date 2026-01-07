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
use App\Notifications\AccountApproved;
use App\Notifications\FirebaseNotification;
use App\Notifications\FirebaseWebPanelNotification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
//use Minishlink\WebPush\WebPush;
//use Minishlink\WebPush\Subscription;
use Notification;

class TicketMessageFileNote extends Controller
{

    protected $feature = 'ticket-messages';

    public function __construct()
    {
        $this->middleware('auth:sanctum');
        parent::__construct();
    }


    public function store(Request $request)
    {
        $froalaCopyRight = '<p data-f-id="pbf" style="text-align: center; font-size: 14px; margin-top: 30px; opacity: 0.65; font-family: sans-serif;">Powered by <a href="https://www.froala.com/wysiwyg-editor?pb=1" title="Froala Editor">Froala Editor</a></p>';
        $froalaCopyRight2 = 'Powered by';
        $froalaCopyRight3 = 'Froala Editor';

        $validate = $request->validate([
           'ticket_message_id' => 'required|numeric|exists:ticket_messages,id',
           'description' => 'required|string',
           'department' => 'nullable|in:'.implode(',',\App\Constants\FileNoteConstant::DEPARTMENTS),
           'amount' => 'nullable|integer',
           'date_used' => 'nullable|date',
        ]);

        $ticketMessageID = $request->get('ticket_message_id');
        $ticketMessage = TicketMessage::query()->where(['id'=>$ticketMessageID])->firstOrFail();
        $ticket = Ticket::query()->where(['id'=>$ticketMessage->ticket_id])->firstOrFail();
        if(empty($ticket->apply_id)) return success_true(false);
        $apply = Apply::query()->where(['id'=>$ticket->apply_id])->firstOrFail();
        $save = new FileNote();
        $save->apply_id = $apply->id;
        $save->user_id = $apply->user_id;
        $save->visa_id = $apply->visa_id;
        $save->date_used = $request->get('date_used');
        $save->description = str_replace([$froalaCopyRight,$froalaCopyRight2,$froalaCopyRight3], '', $request->get('description'));
        $save->amount = $request->get('amount');
        $save->department = $request->get('department');
        $save->unit = 'Minutes';
        $save->level_of_important = $request->get('level_of_important');
        $save->creator_id = auth()->user()->id;
        $save->save();
        return success_true(1);
    }
}
