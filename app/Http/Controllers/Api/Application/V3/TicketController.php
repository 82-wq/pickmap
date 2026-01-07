<?php

namespace App\Http\Controllers\Api\Application\V3;

use App\Constants\ApplyConstant;
use App\Constants\TicketConstant;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Application\V3\Tickets\TicketStoreRequest;
use App\Http\Requests\Api\Application\V3\Tickets\TicketUpdateRequest;
use App\Http\Resources\Application\V3\Tickets\TicketMessageResource;
use App\Http\Resources\Application\V3\Tickets\TicketMessageSearchResource;
use App\Http\Resources\Application\V3\Tickets\TicketResource;
use App\Models\Apply;
use App\Models\Ticket;
use App\Models\TicketAssign;
use App\Models\TicketMessage;
use App\Models\User;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    /**
     * @OA\Get(
     *  path="/api/v3/tickets",
     *  security={ {"sanctum": {} }},
     *  summary="Tickets list",
     *  tags={"tickets","all"},
     *  @OA\Parameter(
     *      name="search",
     *      description="Search by subject | ticket number",
     *      example="درخواست مشاوره",
     *      in="query",
     *      required=false,
     *      @OA\Schema(type="string")
     *  ),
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
     *  @OA\Parameter(
     *      name="status",
     *      description="Filter list by status",
     *      example=1266,
     *      in="query",
     *      required=false,
     *      @OA\Schema(type="string")
     *  ),
     *  @OA\Parameter(
     *      name="department",
     *      description="Filter list by department",
     *      example="executive",
     *      in="query",
     *      required=false,
     *      @OA\Schema(type="string")
     *  ),
     *  @OA\Parameter(
     *      name="priority",
     *      description="Filter list by priority | Disable at now",
     *      example="waiting",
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
     * @return TicketResource
     */
    public function index(Request $request)
    {
        if ($request->has('search') && $request->get('search') != '') {
            return $this->searchInTicketMessage($request);
        }
        $userID = auth()->id();
        $tickets = Ticket::query()->where(['user_id' => $userID])
            ->whereNull('deleted_at');
        if($request->get('department')){
            $tickets = $tickets->where('department',$request->get('department'));
        }
        if($request->get('apply_id')){
            $tickets = $tickets->where('apply_id',$request->get('apply_id'));
        }
            //            ->orderByRaw("FIELD(status, 'answered', 'waiting', 'closed')")
        $tickets = $tickets->orderBy('updated_at', $request->get('order_by', 'DESC'))
            ->with(['LastMessage', 'messagesUnReadForSupport']);
        if ($request->has('pagination') && $request->get('pagination') == 1) {
            $tickets = $tickets->paginate($request->get('limit', 10));
        } else {
            $tickets = $tickets->get();
        }
        return TicketResource::collection($tickets);
    }

    private function searchInTicketMessage($request)
    {
        $searchTerm = $request->get('search');
        $userID = auth()->id();
        $tickets = Ticket::query()
            ->where(['user_id' => $userID])
            ->whereNull('deleted_at')->pluck('id');
        if ($tickets) {
            $TicketMessages = TicketMessage::query()
                ->whereIn('ticket_id', $tickets)
                ->whereNull('deleted_at')
                ->where('content', 'like', '%' . $request->get('search') . '%')
                ->orWhereHas('ticket', function ($query) use ($searchTerm,$tickets) {
                    return $query->whereIn('id', $tickets)
                        ->whereNull('deleted_at')
                        ->where('subject', 'like', '%' . $searchTerm . '%');
                })
                ->with(['ticket'])
                ->orderBy('updated_at', $request->get('order_by', 'DESC'));
            if($request->has('pagination')){
                $TicketMessages = $TicketMessages->paginate($request->get('limit', 10));
            }else{
                $TicketMessages = $TicketMessages->get();
            }
            $TicketMessages->each(function ($TicketMessage) use ($searchTerm) {
                    $content = htmlspecialchars(strip_tags($TicketMessage->content));
                    $position = strpos($content, $searchTerm);

                    if($TicketMessage->ticket && !empty($TicketMessage->ticket->subject)){
                        $subjectBold = str_replace($searchTerm, '<b>' . $searchTerm . '</b>', $TicketMessage->ticket->subject);
                        $TicketMessage->ticket->subject = $subjectBold;
                    }

                    if ($position !== false) {
                        // استخراج ۱۰ کاراکتر قبل و بعد از کلمه مورد جستجو
                        $start = max(0, $position - 20);
                        $length = strlen($searchTerm) + 100; // ۱۰ کاراکتر قبل و ۱۰ کاراکتر بعد
                        $extractedContent = substr($content, $start, $length);

                        // جایگزینی کلمه مورد جستجو با تگ <b>
                        $highlightedContent = str_replace($searchTerm, '<b>' . $searchTerm . '</b>', $extractedContent);

                        // بررسی کدگذاری و تبدیل به UTF-8 در صورت نیاز
                        $encoding = mb_detect_encoding($highlightedContent);
                        $highlightedContent = mb_convert_encoding($highlightedContent, 'UTF-8', 'UTF-8');

                        $TicketMessage->content = $highlightedContent;

                    }
                });

            return  TicketMessageSearchResource::collection($TicketMessages);
        }
        return null;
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
    public function show($id, Request $request)
    {
        $userID = auth()->id();
        $ticket = Ticket::query()->where(['user_id' => $userID, 'id' => $id])->whereNull('deleted_at')->firstOrFail();
        $ticketMessage = TicketMessage::query()
            ->whereNull('deleted_at')
            ->with(['files'])
            ->where('ticket_id', $id)
            ->orderBy('id', $request->get('order_by', 'DESC'))->get();
        TicketMessage::query()->where(['ticket_id' => $id, 'role' => TicketConstant::TicketMessageRole_Support])->update(['is_read' => 1]);
        return TicketMessageResource::collection($ticketMessage);
    }

    /**
     * @OA\Post(
     *     path="/api/v3/tickets",
     *     security={ {"sanctum": {} }},
     *     summary="Store new ticket",
     *     tags={"tickets","post"},
     *     @OA\RequestBody(
     *         @OA\JsonContent(),
     *         @OA\MediaType(
     *            mediaType="multipart/form-data",
     *            @OA\Schema(
     *               type="object",
     *               required={"user_id","apply_id", "subject", "department","content"},
     *               @OA\Property(property="user_id", type="number"),
     *               @OA\Property(property="apply_id", type="number"),
     *               @OA\Property(property="subject", type="text"),
     *               @OA\Property(property="department", type="text"),
     *               @OA\Property(property="content", type="text")
     *            ),
     *        ),
     *    ),
     *     @OA\Response(
     *         response=200,
     *         description="Address is Stored",
     *         @OA\JsonContent()
     *     )  ,
     *     @OA\Response(
     *         response=422,
     *         description="دسترسی ندارید",
     *         @OA\JsonContent()
     *     )
     * )
     *
     * @param TicketStoreRequest $request
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(TicketStoreRequest $request)
    {
        $user = User::query()->where(['id' => auth()->id()])->first();
        if ($user && $user->type == 'user') {
            return success_false(['error' => [__('Access denied!')]]);
        }
        $apply = Apply::query()->where(['id' => $request->get('apply_id')])->first();
        $contract_status_arr = [
            ApplyConstant::contract_status_close,
            ApplyConstant::contract_status_terminated,

        ];
        if (in_array($apply->contract_status,$contract_status_arr)){
            //return apply closed
            return success_false(['error' => ['پرونده شما بسته شده است!']]);
        }

        $sts_arr =[
            ApplyConstant::Status_Refused,
            ApplyConstant::Status_Rescinded,
        ];
        if (in_array($apply->status,$sts_arr)){
            //return apply closed
            return success_false(['error' => ['پرونده شما بسته شده است!']]);
        }
        if ($apply) {
            $apply_time_label_id = $apply->label_id;
            $apply_time_operator_id = $apply->operator_id;
        } else {
            $apply_time_label_id = null;
            $apply_time_operator_id = null;
        }
        $saveTicket = Ticket::query()->insertGetId(
            [
                'user_id' => auth()->id(),
                'apply_id' => $request->get('apply_id'),
                'subject' => $request->get('subject'),
                'department' => $request->get('department'),
                'priority' => $request->get('priority'),
                'ticket_number' => date('YmdHms') . rand(11111, 99999),
                'status' => TicketConstant::Status_Waiting,
                'client_can_send_file' => 0,
                'apply_time_label_id_start_ticket' => $apply_time_label_id,
                'apply_time_operator_id_start_ticket' => $apply_time_operator_id,
                'creator_id' => auth()->id(),
            ]
        );
        $saveTicketMessage = TicketMessage::query()->insertGetId(
            [
                'ticket_id' => $saveTicket,
                'user_id' => auth()->id(),
                'role' => TicketConstant::TicketMessageRole_Client,
                'content' => wrapLinks($request->get('content')),
                'is_read' => 0,
                'is_sent_alert' => 1,
            ]
        );

        if ($request->get('department') == TicketConstant::Department_Executive) {
            if ($apply_time_operator_id) {
                $assign = TicketAssign::query()->insertGetId(
                    [
                        'from_user_id' => auth()->id(),
                        'to_user_id' => $apply_time_operator_id,
                        'ticket_id' => $saveTicket,
                        'is_archive' => 0,
                        'is_pin' => 0,
                        'is_notif_avalible' => 1,
                    ]
                );
            }
        }

        return success_true(__("Create"), __("Ticket create successfully"));
    }

    public function update($id, TicketUpdateRequest $request)
    {
        $userID = auth()->id();
        $ticket = Ticket::query()->where(['id' => (int)$id, 'user_id' => $userID])->whereNull('deleted_at')->firstOrFail();
        if ($request->get('type') == "status") {
            $ticket->update(['status' => $request->get('status')]);
            $ticket->refresh();
        }
        return success_true(__("Update"), __("Ticket update successfully"));
    }
}
