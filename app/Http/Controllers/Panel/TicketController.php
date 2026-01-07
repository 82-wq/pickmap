<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\TicketAssign;
use App\Models\User;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    protected $feature = 'tickets';

    public function index(Request $request)
    {
        return view('panel.ticket.index',[]);
    }

    public function show($id,Request $request)
    {
        $ticket = Ticket::query()->where(['id'=>$id])
            ->orWhere(['ticket_number'=>$id])
            ->with(['apply','applyTimeLabelStartTicket','applyTimeLabelEndTicket','applyTimeOperatorStartTicker','applyTimeOperatorEndTicker'])
            ->first();
        $user = User::query()->where(['id'=>$ticket->user_id])->with(['applies'])->first();
        $current_operator = TicketAssign::query()->where(['to_user_id'=>auth()->user()->id,'ticket_id'=>$ticket->id])->first();
        $assignTicketTo = TicketAssign::query()->where(['ticket_id'=>$id])->with(['to_user'])->get();
        $return = [
            'ticket'=>$ticket,
            'user'=>$user,
            'current_operator'=>$current_operator,
            'assignTicketTo'=>$assignTicketTo
        ];
        if($request->has('json') && $request->get('json') == 1)
            return success_true($return);
        return view('panel.ticket.show',$return);
    }
}
