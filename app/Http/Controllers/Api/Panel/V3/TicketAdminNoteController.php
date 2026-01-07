<?php

namespace App\Http\Controllers\Api\Panel\V3;
use App\Constants\TicketConstant;
use App\Http\Controllers\Controller;
use App\Http\Resources\Panel\V3\TicketAdminNoteResource;
use App\Http\Resources\Panel\V3\TicketMessageResource;
use App\Http\Requests\Api\Panel\V3\TicketAdminNote\StoreRequest;
use App\Models\TicketAdminNote;
use App\Models\TicketMessage;
use Illuminate\Http\Request;


class TicketAdminNoteController extends Controller
{

    protected $feature = 'ticket-admin-note';

    public function __construct()
    {
        $this->middleware('auth:sanctum');
        parent::__construct();
    }

    public function index(Request $request)
    {
        $ticketAdminNote = TicketAdminNote::query()->where(['ticket_id'=>$request->get('ticket_id')])->with(['user'])->orderBy('id','DESC')->get();
        return TicketAdminNoteResource::collection($ticketAdminNote);
    }

    public function store(StoreRequest $request)
    {

        $save = new TicketAdminNote();
        $save->user_id = auth()->user()->id;
        $save->ticket_id = $request->get('ticket_id');
        $save->content = htmlspecialchars(strip_tags($request->get('content')));;
        $save->save();
        $save->refresh();
        return success_true(new TicketAdminNoteResource($save));
    }
}
