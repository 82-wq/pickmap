<?php

namespace App\Http\Controllers\Panel;

use App\Constants\TicketConstant;
use App\Http\Controllers\Controller;
use App\Http\Controllers\FarazSMS;
use App\Http\Controllers\Pkg\UploadFileController;
use App\Models\Apply;
use App\Models\Ticket;
use App\Models\TicketAssign;
use App\Models\TicketMessage;
use App\Models\TicketMessageFile;
use App\Models\User;
use App\Notifications\FirebaseNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Notification;

class TicketGeneralController extends Controller
{
    protected $feature = 'tickets-general';

    public function index(Request $request)
    {
        return view('panel.ticket-general.index', []);
    }

    public function store(Request $request)
    {
        ini_set('memory_limit', '1G');
        ini_set('max_execution_time', 3600);
        $SEND_SMS = 1;//$request->get('send_sms', 1);
        $SEND_Notification = 1;//$request->get('send_notif', 1);
        $USER_CAN_SEND_FILE = $request->get('user_send_file', 0);
        $visa_id = $request->get('visa_id');
        $labels = $request->get('label_id');
        $subject = $request->get('subject');
        $status = $request->get('status',TicketConstant::Status_Answered);
        $department = $request->get('department');
        $content = FixFroalaEditorContent($request->get('content'));
        $auth_id = auth()->id();

        $fileArray = [];
        if ($request->hasFile('file')) {
            foreach ($request->file('file') as $file) {
                if (in_array($this->FindFormat($file->getClientOriginalExtension()), TicketConstant::TicketMessageFileTypes)) {
//                    $type = $this->FindFormat($file->getClientOriginalExtension());
                    $file = UploadFileController::upload($file);
                    array_push($fileArray, [
                        'url' => $file ? $file['url'] : null,
                        'name' => $file ? $file['name'] : null,
                        'type' => $file ? $this->FindFormat($file['type']) : null,
                        'size' => $file ? $file['size'] : null,
                    ]);
                }
            }
        }

        if (!empty($visa_id) && !empty($labels)) {
            $applies = Apply::query()
                ->where(['visa_id' => $visa_id,'status'=>'in_progress'])
                ->whereIn('label_id', $labels)
                ->select(['id', 'visa_id', 'label_id', 'user_id', 'operator_id'])
                ->without(['user', 'visa', 'state', 'operator', 'package'])->get();
            if (!empty($applies)) {
                foreach ($applies as $apply) {
                    $operator_id = !empty($apply->operator_id) ? $apply->operator_id : null;
                    $ticket_number = date('YmdHms') . rand(11111, 99999);
                    if (!empty($apply->user_id)) {
                        $Ticket = Ticket::query()
                            ->insertGetId([
                                              'user_id' => $apply->user_id,
                                              'apply_id' => $apply->id,
                                              'subject' => $subject,
                                              'department' => $department,
                                              'priority' => 'high',
                                              'ticket_number' => $ticket_number,
                                              'status' => $status,
                                              'client_can_send_file' => $USER_CAN_SEND_FILE,
                                              'apply_time_label_id_start_ticket' => $apply->label_id ?: null,
                                              'apply_time_operator_id_start_ticket' => $operator_id,
                                'creator_id' => $auth_id,
                            ]);


                        $selected_operator_id = $request->has('operator_id') ? $request->get('operator_id') : $operator_id;
                        if (!empty($selected_operator_id)) {
                            $assignTicket = TicketAssign::query()
                                ->insertGetId([
                                                  'from_user_id' => ($selected_operator_id ? $selected_operator_id : 12144),
                                                  'to_user_id' => ($selected_operator_id ? $selected_operator_id : 12144),
                                                  'ticket_id' => $Ticket,
                                                  'is_archive' => 0,
                                                  'is_notif_avalible' => 1]);
                        }

                        //12144 کارشناس ویزاپیک
                        $ticketMessage = TicketMessage::query()
                            ->insertGetId([
                                              'ticket_id' => $Ticket,
                                              'user_id' => ($selected_operator_id ? $selected_operator_id : 12144),
                                              'role' => TicketConstant::TicketMessageRole_Support,
                                              'content' => $content,
                                              'is_read' => 0,
                                              'is_sent_alert' => 0,
                                              ]);


                        if (!empty($fileArray)) {
                            foreach ($fileArray as $file) {
                                $TicketMessageFile = TicketMessageFile::query()
                                    ->insertGetId([
                                                      'ticket_message_id' => $ticketMessage,
                                                      'name' => $file['name'],
                                                      'url' => $file['url'],
                                                      'size' => $file['size'],
                                                      'type' => $file['type']
                                                  ]);
                            }
                        }


//                        if ($SEND_SMS == 1) {
//                            $user = User::query()->where(['id' => $apply->user_id])->first();
//                            if ($user) {
//                                $mobile = $user->mobile;
//                                if ($mobile) {
//                                    $FarazSMS = new FarazSMS;
//                                    $FarazSMS->SendByPattern(
//                                        [$mobile],
//                                        'CreateTicket',
//                                        ['user_name' => (string)$user->first_name]
//                                    );
//                                }
//                            }
//                        }

//                        if ($SEND_Notification == 1) {
//                            $ticket_title = 'تیکت جدید';
//                            $ticket_description = 'شماره: ' . $ticket_number;
//                            $ticket_description .= '  ' . shortText($subject);
//                            $UserTokens = DB::table('personal_access_tokens')
//                                ->where(['tokenable_type' => 'App\Models\User', 'tokenable_id' => $apply->user_id])
//                                ->whereNotNull('notification_token')
//                                ->pluck('notification_token')
//                                ->toArray();
//                            if (!empty($UserTokens)) {
//                                Notification::sendNow(null, new FirebaseNotification($UserTokens, $ticket_title, $ticket_description));
//                            }
//                        }
                    }
                }
            }
        }
        return redirect()->back()->with('success', 'ALL DONE! ;)');
    }

    private function FindFormat($format)
    {
        if ($format == 'pdf') {
            $format = TicketConstant::TicketMessageFileType_PDF;
        } else if ($format == 'jpg' || $format == 'png' || $format == 'jpeg') {
            $format = TicketConstant::TicketMessageFileType_Image;
        } else if ($format == 'mp4' || $format == 'avi' || $format == 'wav') {
            $format = TicketConstant::TicketMessageFileType_Video;
        } else if ($format == 'mp3') {
            $format = TicketConstant::TicketMessageFileType_Audio;
        } else {
            $format = TicketConstant::TicketMessageFileType_Doc;
        }
        return $format;
    }

}
