<?php

namespace App\Http\Controllers\Api\Panel\V3;

use App\Constants\TicketConstant;
use App\Http\Controllers\Controller;
use App\Http\Controllers\FarazSMS;
use App\Http\Controllers\Pkg\UploadFileController;
use App\Http\Controllers\VisaPickMailSender;
use App\Http\Controllers\VisaPickWebPushNotification;
use App\Http\Requests\Api\Panel\V3\Ticket\TicketMessageStoreRequest;
use App\Http\Resources\Panel\V3\TicketMessageResource;
use App\Http\Requests\Api\Panel\V3\Ticket\StoreRequest;
use App\Models\Ticket;
use App\Models\TicketAssign;
use App\Models\TicketMessage;
use App\Models\TicketMessageFile;
use App\Models\User;
use App\Models\UserNotifications;
use App\Notifications\AccountApproved;
use App\Notifications\FirebaseNotification;
use App\Notifications\FirebaseWebPanelNotification;
use Carbon\Carbon;
use Http\Client\Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

//use Minishlink\WebPush\WebPush;
//use Minishlink\WebPush\Subscription;
use Notification;

class TicketMessageController extends Controller
{

    protected $feature = 'ticket-messages';

    public function __construct()
    {
        $this->middleware('auth:sanctum');
        parent::__construct();
    }


    public function store(TicketMessageStoreRequest $request)
    {
        $froalaCopyRight = '<p data-f-id="pbf" style="text-align: center; font-size: 14px; margin-top: 30px; opacity: 0.65; font-family: sans-serif;">Powered by <a href="https://www.froala.com/wysiwyg-editor?pb=1" title="Froala Editor">Froala Editor</a></p>';
        $froalaCopyRight2 = 'Powered by';
        $froalaCopyRight3 = 'Froala Editor';
        //        dd($request);
        TicketAssign::query()->updateOrInsert(
            [
                'ticket_id' => $request->get('ticket_id'),
                'from_user_id' => auth()->user()->id,
                'to_user_id' => auth()->user()->id,
                'is_archive' => 0,
                'is_pin' => 0,
            ]
        );
        $save = new TicketMessage();
        $save->user_id = auth()->user()->id;
        $save->ticket_id = $request->get('ticket_id');
        $save->role = TicketConstant::TicketMessageRole_Support;
        $save->content = str_replace([$froalaCopyRight, $froalaCopyRight2, $froalaCopyRight3], '', $request->get('content'));
        $text = shortText(str_replace([$froalaCopyRight, $froalaCopyRight2, $froalaCopyRight3], '', $request->get('content')));
        $save->is_read = 0;
        $save->is_sent_alert = 0; // real time send notification
        $save->save();
        $save->refresh();

        $ticket_message_id = $save->id;


        if ($request->has('file_number')) {
            $file_number = $request->get('file_number');
            if ($file_number > 0) {
                foreach ($request->file('file') as $key => $file) {
                    // && in_array($this->FindFormat($file->getClientOriginalExtension()),TicketConstant::TicketMessageFileTypes)
                    //                    if($save->ticket_id == 156){
                    //                        dd($file);
                    //                        $fileMimeType = finfo_file(finfo_open(FILEINFO_MIME_TYPE), $file->getRealPath());
                    //                        $fileMimeType = $file->getClientMimeType();
                    //                        if ($fileMimeType === 'application/octet-stream') {
                    //                            // Handle as necessary
                    //                            $finfo = finfo_open(FILEINFO_MIME_TYPE);
                    //                            $mimeType = finfo_file($finfo, $file->getRealPath());
                    //                            finfo_close($finfo);
                    //
                    //                            dd('File MIME type: ' . $mimeType);
                    //                            $format = $file->getClientOriginalExtension();
                    //                            dd($file->getExtension());
                    //                        }
                    //                    }
                    if ($file && $file->isValid() && in_array($this->FindFormat($file->getClientOriginalExtension()), TicketConstant::TicketMessageFileTypes)) {

                        $file = UploadFileController::upload($file);

                        $ticket_message_file = new TicketMessageFile();
                        $ticket_message_file->ticket_message_id = $ticket_message_id;
                        //                        $ticket_message_file->url = $file->store('uploads/ticket', ['disk' => 'uploads']);
                        $ticket_message_file->url = $file ? $file['url'] : null;
                        //                        $ticket_message_file->size = $file->getSize();
                        $ticket_message_file->size = $file ? $file['size'] : null;
                        //                        $ticket_message_file->name = shortText($file->getClientOriginalName()?:'',191);
                        $ticket_message_file->name = $file ? shortText($file['name'] ?: '', 191) : null;
                        //                        $ticket_message_file->type = $this->FindFormat($file->getClientOriginalExtension());
                        $ticket_message_file->type = $file ? $file['type'] : null;

                        $ticket_message_file->save();
                    }
                }
            }
        }

        $ticket = Ticket::query()->where(['id' => $request->get('ticket_id')])->first();
        Ticket::query()->where(['id' => $request->get('ticket_id')])->update([
                                                                                 'updated_at' => Carbon::now(),
                                                                                 'status' => TicketConstant::Status_Answered]);

        $ticket_title = 'پیام جدید در تیکت';
        $ticket_description = 'پیام جدید در تیکت شماره: ' . $ticket->ticket_number;
        if ($text != null) {
            $ticket_description .= '  ' . $text;
        }
        $ticket_url = $ticket->url;
        $user_ids = TicketAssign::query()
            ->where(['ticket_id' => $ticket->id, 'is_archive' => 0, 'is_notif_avalible' => 1])
            ->pluck('to_user_id')->toArray();
        $user_ids = array_diff($user_ids, [auth()->user()->id]);
        if (!empty($user_ids)) {
            VisaPickWebPushNotification::Push($ticket_title, $ticket_description, $ticket_url, $user_ids);
            foreach ($user_ids as $uid) {
                UserNotifications::query()->insert(
                    [
                        'user_id' => $uid,
                        'title' => $ticket_title,
                        'content' => $ticket_description,
                        'link' => $ticket_url,
                    ]
                );
            }
        }

        //        $UserTokens = DB::table('personal_access_tokens')
        //            ->where(['tokenable_type' => 'App\Models\User', 'tokenable_id' => $ticket->user_id])
        //            ->whereNotNull('notification_token')
        //            ->pluck('notification_token')
        //            ->toArray();
        //        if (!empty($UserTokens)) {
        //            Notification::sendNow(null, new FirebaseNotification($UserTokens, $ticket_title, $ticket_description));
        //        }

        //        $user = User::query()->where(['id'=>$ticket->user_id])->first();
        //        if($user){
        //            $mobile = $user->mobile;
        //            $userId = $user->id;
        //            if($mobile){
        //                $FarazSMS = new FarazSMS;
        //                $FarazSMS->SendByPattern(
        //                    [$mobile],
        //                    'CreateTicketMessage',
        //                    ['ticket_number'=>(string) $ticket->ticket_number]
        //                );
        //            }
        //
        //            if(!empty($user->email)){
        //                $email = new VisaPickMailSender;
        //                $email->SendByEmailAddresses([$user->email],'ticket',['ticket_number'=>$ticket->ticket_number]);
        //            }
        //
        //        }
        return success_true(new TicketMessageResource($save));
    }

    private function FindFormat($format)
    {
        //        $format = 'unknown';

        if ($format == 'pdf') {
            $format = TicketConstant::TicketMessageFileType_PDF;
        } else if ($format == 'jpg' || $format == 'png' || $format == 'jpeg') {
            $format = TicketConstant::TicketMessageFileType_Image;
        } else if ($format == 'mp4' || $format == 'avi' || $format == 'wav' || $format == 'mpeg') {
            $format = TicketConstant::TicketMessageFileType_Video;
        } else if ($format == 'mp3' || $format == 'MP3') {
            $format = TicketConstant::TicketMessageFileType_Audio;
        } else {
            $format = TicketConstant::TicketMessageFileType_Doc;
        }
        return $format;
    }


    public function show($id, Request $request)
    {
        $ticketMessage = TicketMessage::query()->where(['id' => $id])->firstOrFail();
        return success_true(new TicketMessageResource($ticketMessage));
    }

    public function destroy($id)
    {
        $ticketMessage = TicketMessage::query()->where(['id' => $id])->first();
        if (checkIsSuperAdmin()) {
            $ticketMessage->update(['deleted_at' => Carbon::now()]);

            return success_true(true);
        } else {
            //check
            if (in_array('ticket-messages.destroy', auth()->user()->permissions()->pluck('name')->toArray())) {
                return success_false(['error' => ['محدودیت دسترسی!']]);
            }
            if ($ticketMessage->is_read != 0) {
                return success_false(['error' => ['پیام خوانده شده']]);
            }
            if ($ticketMessage->role != TicketConstant::TicketMessageRole_Support
                || $ticketMessage->user_id != auth()->user()->id) {
                return success_false(['error' => ['شما نمیتوانید پیام های دیگران را حذف کنید!']]);
            }

            if($ticketMessage->is_read == 0 && $ticketMessage->role == TicketConstant::TicketMessageRole_Support && $ticketMessage->user_id == auth()->user()->id) {
                $ticketMessage->update(['deleted_at' => Carbon::now()]);
                return success_true(true);
            }else{
                return success_false(['error' =>['محدودیت دسترسی!']]);
            }
        }
        return success_true(true);
    }
}
