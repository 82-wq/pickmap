<?php

namespace App\Http\Controllers\Api\Panel\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Panel\V1\TicketResource;
use App\Models\Ticket;
use App\Models\TicketAssign;
use Illuminate\Http\Request;

class TicketAssignController extends Controller
{
    public function index(Request $request)
    {
        $users = TicketAssign::UsersFromTicket($request->ticket_id);
        return Response()->json(['msg' => 'create successfully','users' => $users]);
    }

    public function show($id)
    {

    }

    public function store(Request $request)
    {
        $data = $request->only(['ticket_id','user_id']);
        $result = TicketAssign::query()->firstOrCreate($data);

        $users = $result->UsersFromTicket($request->ticket_id);
        if ($result instanceof TicketAssign)
            return Response()->json(['msg' => 'create successfully','users' => $users]);
        else
            return Response()->json(['msg' => 'create failed'],422);

    }

    public function destroy($id)
    {
        return TicketAssign::query()->where('id',$id)->first()->delete();
    }
}
