<?php

namespace App\Http\Controllers\Api\Application\V3;

use App\Constants\TicketConstant;
use App\Http\Controllers\Controller;
use App\Http\Controllers\VisaPickWebPushNotification;
use App\Http\Requests\Api\Application\V3\Tickets\TicketMessageStoreRequest;
use App\Http\Requests\Api\Application\V3\Tickets\TicketMessageUpdateRequest;
use App\Http\Resources\Application\V3\Tickets\TicketMessageResource;
use App\Http\Resources\Panel\V3\TicketMessageFileResource;
use App\Models\Apply;
use App\Models\Ticket;
use App\Models\TicketAssign;
use App\Models\TicketMessage;
use App\Models\TicketMessageFile;
use App\Models\UserNotifications;
use App\Notifications\FirebaseNotification;
use Carbon\Carbon;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Notification;

class TicketMessageController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function index(Request $request)
    {
        //        $userID = auth()->id();
        //        $tickets = Ticket::query()->where('user_id', $userID)
        //            ->orderBy('id', $request->get('order_by', 'DESC'))
        //            ->with(['LastMessage'])
        //            ->get();
        //        return TicketResource::collection($tickets);
    }

    public function show($id, Request $request)
    {
        //        $userID = auth()->id();
        //        $ticket = Ticket::query()->where(['user_id' => $userID])->firstOrFail();
        //        $ticketMessage = TicketMessage::query()->where('ticket_id', $ticket->id)->orderBy('id', $request->get('order_by', 'DESC'))->get();
        //        $ticketMessageSeen = TicketMessage::query()->where(['ticket_id' => $ticket->id, 'role' => TicketConstant::TicketMessageRole_Support])->update(['is_read' => 1]);
        //        return TicketMessageResource::collection($ticketMessage);
    }

    public function store(TicketMessageStoreRequest $request)
    {
        $checkTicket = Ticket::query()->where(['id'=>$request->get('ticket_id')])->first();
        if($checkTicket && $checkTicket->status == TicketConstant::Status_Closed){
            return success_false(['ticket'=>['تیکت بسته شده است.']]);
        }
        $save = new TicketMessage();
        $save->user_id = auth()->id();
        $save->ticket_id = $request->get('ticket_id');
        $save->role = TicketConstant::TicketMessageRole_Client;

        $save->content = wrapLinks(htmlspecialchars(strip_tags($request->get('content'))));
        $text = shortText($request->get('content'));

        $save->is_read = 0;
        $save->is_sent_alert = 1; // no notification for operator
        $save->save();
        $save->refresh();

        $ticket_message_id = $save->id;


        if ($request->has('file_number')) {
            $file_number = $request->get('file_number');
            if ($file_number > 0) {
                if ($request->has('is_web') && $request->get('is_web') == 1) {
                    $ticket_message_file = new TicketMessageFile;
                    $ticket_message_file->ticket_message_id = $ticket_message_id;
                    $ticket_message_file->url = $request->file_web_url;
                    $ticket_message_file->size = null;
                    $ticket_message_file->type = $request->file_web_format_type;
                    $ticket_message_file->save();
                } else {
                    if ($request->hasFile('file')) {
                        $file = $request->file('file');
                        //                        if (in_array($this->FindFormat($file->getClientOriginalExtension()), TicketConstant::TicketMessageFileTypes)) {
                        $ticket_message_file = new TicketMessageFile;
                        $ticket_message_file->ticket_message_id = $ticket_message_id;
                        $ticket_message_file->url = $file->store('uploads/'.date('Ym'), ['disk' => 'uploads']);
                        $ticket_message_file->size = $file->getSize();
                        $ticket_message_file->type = $this->FindFormat($file->getClientOriginalExtension());
                        $ticket_message_file->save();
                        //                        }
                    }

                }
            }
        }

        Ticket::query()->where(['id' => $request->get('ticket_id')])->update(
            [
                'updated_at' => Carbon::now(),
                'status' => TicketConstant::Status_Waiting,
            ]);


        return success_true(new TicketMessageResource($save));
    }


    private function FindFormat($format)
    {
        if ($format == 'pdf' || $format == 'PDF') {
            $format = TicketConstant::TicketMessageFileType_PDF;
        } else if ($format == 'jpg' || $format == 'png' || $format == 'jpeg' || $format == 'JPG' || $format == 'PNG' || $format == 'JPEG') {
            $format = TicketConstant::TicketMessageFileType_Image;
        } else if ($format == 'mp4' || $format == 'avi' || $format == 'wav' || $format == 'MP$' || $format == 'AVI' || $format == 'WAV') {
            $format = TicketConstant::TicketMessageFileType_Video;
        } else if ($format == 'mp3' || $format == 'MP3') {
            $format = TicketConstant::TicketMessageFileType_Audio;
        } else if ($format == 'doc' || $format == 'docx' || $format == 'xlx' || $format == 'xlsx') {
            $format = TicketConstant::TicketMessageFileType_Doc;
        } else {
            $format = TicketConstant::TicketMessageFileType_Doc;
        }
        return $format;
    }

    public function update($id, TicketMessageUpdateRequest $request)
    {
        $ticketMessage = TicketMessage::query()->where(['id'=>$id])->firstOrFail();
        $ticket_message_file = new TicketMessageFile;
        $ticket_message_file->ticket_message_id = $ticketMessage->id;
        $ticket_message_file->name = !empty($request->file_name) ? shortText( $request->file_name,191) : null;
        $ticket_message_file->url = $request->file_web_url;
        $ticket_message_file->size = $request->file_size;
        $ticket_message_file->type = $this->FindFormat($request->file_format_type);
        $ticket_message_file->save();
        $ticket_message_file->refresh();
        return success_true(new TicketMessageFileResource($ticket_message_file),"فایل با موفقیت آپلود شد");
    }
}
