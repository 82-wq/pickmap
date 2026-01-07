<?php

namespace App\Http\Controllers\Api\Application\V3;

use App\Constants\TicketConstant;
use App\Http\Controllers\Controller;
use App\Http\Resources\Application\V3\EOIResource;
use App\Models\EOI;
use App\Models\Ticket;
use App\Models\TicketMessage;
use App\Models\User;
use Illuminate\Http\Request;

class EoiController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    /**
     * @OA\Get(
     *  path="/api/v3/eoi",
     *  security={ {"sanctum": {} }},
     *  summary="EOI list",
     *  tags={"eoi","all"},
     *  @OA\Parameter(
     *      name="user_id",
     *      description="Filter list by user_id",
     *      example=2,
     *      in="query",
     *      required=false,
     *      @OA\Schema(type="string")
     *  ),
     *  @OA\Parameter(
     *      name="apply_id",
     *      description="Filter list by apply_id",
     *      example=1266,
     *      in="query",
     *      required=false,
     *      @OA\Schema(type="string")
     *  ),
     *   @OA\Response(
     *      response=200,
     *      description="get Successfully",
     *   ),
     *   @OA\Response(
     *      response=422,
     *      description="Access denied",
     *   ),
     * )
     * @param Request $request
     *
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function index(Request $request)
    {
        $userID = auth()->id();
        $user = User::query()->find($userID);
        $userIds = [$user->id];
        if(!empty($user->partner_id)){
            $userIds = [$user->id,$user->partner_id];
        }

        $list = EOI::query()->whereIn('user_id',$userIds);
        if($request->has('apply_id') && !empty($request->get('apply_id'))){
            $list = $list->where('apply_id', $request->get('apply_id'));
        }
        $list = $list->orderBy('updated_at', $request->get('order_by', 'DESC'))
            ->with(['state','operator','eoiLastLog','eoiLog','visa','user','jobCode']);
        if($request->has('pagination') && $request->get('pagination') == 1){
            $list = $list->paginate($request->get('limit',10));
        }else{
            $list = $list->get();
        }
        return EOIResource::collection($list);
    }

    /***
     * @OA\Get (
     *  path="/api/v3/tickets/{id}",
     *  security={ {"sanctum": {} }},
     *  summary="Tickets show",
     *  tags={"tickets","show"},
     * )
     * @param $id
     * @param Request $request
     */
//    public function show($id, Request $request)
//    {
//        $userID = auth()->id();
//        $ticket = Ticket::query()->where(['user_id' => $userID,'id'=>$id])->whereNull('deleted_at')->firstOrFail();
//        $ticketMessage = TicketMessage::query()
//            ->whereNull('deleted_at')
//            ->with(['files'])
//            ->where('ticket_id', $id)
//            ->orderBy('id', $request->get('order_by', 'DESC'))->get();
//        TicketMessage::query()->where(['ticket_id' => $id, 'role' => TicketConstant::TicketMessageRole_Support])->update(['is_read' => 1]);
//        return TicketMessageResource::collection($ticketMessage);
//    }

}
