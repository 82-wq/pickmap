<?php

namespace App\Http\Controllers\Api\Panel\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Panel\V1\TicketResource;
use App\Models\Ticket;
use App\Models\TicketSubject;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    const EXECUTIVE_ROLES= [
        'executionAgent',
        'executionAgent888','executionAgent188','executionAgent888Limit',
        'executionAgentSkill','executionAgentStudent','executionAgentSkill&Student',
        'executionAgentSkill&Operator' ,'executionAgentStudent&Operator'
    ];
    const FINANCIAL = ['accountantAgent','accountantAgent888'];

    const TECHNICAL = ['superAdmin','admin'];

    public function userAccessDepartment($userRoles):array
    {
        $accessTo = [];
        foreach ($userRoles as $role){
            if (in_array($role,self::EXECUTIVE_ROLES))
                $accessTo[] = 'executive';

            if (in_array($role,self::FINANCIAL))
                $accessTo[] = 'financial';

            if (in_array($role,self::TECHNICAL))
                $accessTo[] = 'technical';
        }

        $data = TicketSubject::query()->whereIn('group',$accessTo)->get()->pluck('id');
        return $data->toArray();
    }

    public function index(Request $request)
    {
        $id = auth()->id();
        $query = Ticket::query()->whereNull('parent_id')->groupBy('id');
        $userRoles = auth()->user()->roles->pluck('name')->toArray();

        $accessThisUserTo = $this->userAccessDepartment($userRoles);
        $listOfSubjects = TicketSubject::all();
        if ($request->has('apply_id'))
        {
            $query = $query->where('apply_id',$request->apply_id);
        }


        $query = $query->where(function ($q) use($id,$accessThisUserTo) {
            return $q->orWhereIn('subject_id',$accessThisUserTo)
                ->orWhere('creator_id',$id)
                ->orWhereHas('apply',function ($q) use($id,$accessThisUserTo) {
                    return $q->Where('applies.operator_id',$id);
                })
                ->orWhereHas('assign',function($q) use($id){
                    return $q->where('ticket_assign.user_id',$id);
                });
        });


        $tickets = $query->get();

        if ($request->has('json'))
            return TicketResource::collection($tickets);
        else
            return view('panel.ticket.index',compact('tickets','listOfSubjects'));
    }

    public function show($id)
    {
        $ticket = Ticket::query()->where('id',$id)->first();
        Ticket::setSeen(id:$ticket->id,admin:true,client: null,alsoChild: true);
        $messages = $ticket->messages(true);
        if (request()->has('json'))
            return Response()->json(['ticket' => $ticket,'messages' => $messages]);
        else
            return view('panel.ticket.messages',compact('messages'));
    }

    public function store(Request $request)
    {
        $data = $request->only(['body','parent_id','apply_id','subject_id','subject_text','priority']);
        $data['creator_type'] = 'admin';
        $data['creator_id'] = auth()->id();

        $ticket = Ticket::query()->create($data);

        if ($ticket instanceof Ticket){
            $id  = isset($data['parent_id']) ? $data['parent_id'] : $ticket->id;
            Ticket::setSeen(id:$id,admin:true);
            return Response()->json(['msg' => __('created successfully') , 'ticket_id' => $id]);
        }
        else{
            return Response()->json(['msg' => __('Information could not be saved')]);
        }
    }

    public function update($id,Request $request){
        $data = $request->only('department');
        $result = Ticket::query()->find($id)->update($data);
        if ($result)
            return Response()->json(['msg' => 'update successfully']);
        else
            return Response()->json(['msg' => 'update failed'],500);

    }
}
