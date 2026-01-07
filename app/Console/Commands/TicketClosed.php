<?php

namespace App\Console\Commands;


use App\Constants\TicketConstant;
use App\Http\Controllers\FarazSMS;
use App\Http\Controllers\VisaPickMailSender;
use App\Models\Apply;
use App\Models\Ticket;
use App\Models\TicketMessage;
use App\Models\User;
use App\Notifications\FirebaseNotification;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Notification;

class TicketClosed extends Command
{

    protected $signature = 'ticket:auto-close';
    protected $description = 'close ticket after 10 days';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {

        $TenDaysAgo = Carbon::now()->addDays(-10)->format('Y-m-d');
        $tickets = Ticket::query()
            ->where(['status'=>TicketConstant::Status_Answered])
            ->where('updated_at','<',$TenDaysAgo)
            ->orderBy('updated_at','ASC')
            ->get();
        if(!empty($tickets) && count($tickets)>0){
            foreach ($tickets as $ticket) {
                $message = "<p>دوست عزیز سلام.<br>با توجه به اینکه مدت زیادی از آخرین پیام شما گذشته است، این تیکت به صورت خودکار بسته می&zwnj;شود. اگر همچنان تمایل دارید در این مورد پیگیری انجام دهید، لطفاً یک تیکت جدید باز کرده و پیام خود را ارسال نمایید.<br><br>با تشکر</p>";
                $ticketID = $ticket->id;
                $save = new TicketMessage();
                $save->user_id = 12144;
                $save->ticket_id = $ticketID;
                $save->role = TicketConstant::TicketMessageRole_Support;
                $save->content = $message;
                $save->is_read = 0;
                $save->is_sent_alert = 1; // 1 = real time send notification | 0 = schedule send notif
                $save->save();

                $apply = Apply::query()->where(['id' => $ticket->apply_id])->first();
                $apply_time_label_id = null;
                $apply_time_operator_id = null;
                if ($apply) {
                    $apply_time_label_id = $apply->label_id;
                    $apply_time_operator_id = $apply->operator_id;
                }
                Ticket::query()->where(['id'=>$ticketID])
                    ->update([
                                 'status'=>TicketConstant::Status_Closed,
                                 //'updated_at'=>Carbon::now(),
                                 'apply_time_label_id_end_ticket' => $apply_time_label_id,
                                 'apply_time_operator_id_end_ticket' => $apply_time_operator_id,
                             ]);
            }
        }
    }
}
