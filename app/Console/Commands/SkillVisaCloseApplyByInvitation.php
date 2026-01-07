<?php

namespace App\Console\Commands;


use App\Constants\ActionPlanConstant;
use App\Constants\ApplyConstant;
use App\Constants\TicketConstant;
use App\Http\Controllers\FarazSMS;
use App\Http\Controllers\VisaPickMailSender;
use App\Models\ActionPlan;
use App\Models\ActionPlanNotification;
use App\Models\Apply;
use App\Models\ApplyAssessment;
use App\Models\Invitation;
use App\Models\Ticket;
use App\Models\TicketMessage;
use App\Models\User;
use App\Models\UserNotifications;
use App\Notifications\FirebaseNotification;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Notification;

class SkillVisaCloseApplyByInvitation extends Command
{

    protected $signature = 'applyCloseByInvitation:send-alert';
    protected $description = 'Send apply close by invitation';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        //close apply in skill visa if date is -31 days
        $lastMonth = Carbon::today()->addDays(-31)->toDateString();

        $invitations = Invitation::query()
            ->whereNotNull('visa_result_date')
            ->whereDate('visa_result_date', $lastMonth)
            ->get();
        if (!empty($invitations)) {
            foreach ($invitations as $invitation) {
                $apply = Apply::query()->where(['id' => $invitation->apply_id])->first();
                $apply->update(
                    [
                        'contract_status' => ApplyConstant::contract_status_terminated,
                        'is_active' => 0,
                    ]
                );
            }
        }

        //send Ticket in invitation of skill visa if visa_result_date==today-1
        $yesterday = Carbon::today()->addDays(-1)->toDateString();
        $invitations2 = Invitation::query()
            ->whereNotNull('visa_result_date')
            ->whereDate('visa_result_date', $yesterday)
            ->get();
        if (!empty($invitations2)) {
            foreach ($invitations2 as $invitation2) {
                $apply = Apply::query()->where(['id' => $invitation2->apply_id])->first();

                if($apply){
                    $title = 'دریافت نتیجه ویزا و پایان تعهد ویزاپیک';
                    $message = "<p>سلام و وقت بخیر</p>";
                    $message .= "<p>با توجه به اینکه نتیجه ویزای شما دریافت شده و پرونده شما به پایان مسیر خود رسیده، به اطلاع می‌رسانیم که طبق مفاد قرارداد، تعهد ویزاپیک در قبال این پرونده در حال اتمام است.</p>";
                    $message .= "<p>پرونده شما تا 1 ماه آینده بسته خواهد شد و پس از آن، امکان ارسال تیکت جدید برای این پرونده غیرفعال خواهد شد. با این حال، دسترسی شما به سایر بخش‌های اپلیکیشن پیک‌مپ همچنان برقرار است.</p>";
                    $message .= "<p>در صورتی که پس از بسته شدن پرونده نیاز به ارتباط با تیم ویزاپیک داشتید، لطفاً از طریق شماره تلفن‌های شرکت با ما ارتباط بگیرید.</p>";
                    $message .= "<p>از همراهی شما سپاسگزاریم و برایتان آرزوی موفقیت داریم.</p>";
                    $message .= "<p>تیم ویزاپیک</p>";

                    $ticketID = Ticket::query()
                        ->insertGetId([
                            'user_id' => $apply->user_id,
                            'apply_id' => $apply->id,
                            'subject' => $title,
                            'department' => TicketConstant::Department_Executive,
                            'priority' => TicketConstant::Priority_High,
                            'ticket_number' => generateTicketNumber(),
                            'status' => TicketConstant::Status_Answered,
                            'client_can_send_file' => 0,
                            'creator_id' => $apply->operator_id ? $apply->operator_id : 12144,
                            'apply_time_label_id_start_ticket' => $apply->label_id,
                            'apply_time_operator_id_start_ticket' => $apply->operator_id,
                        ]);
                    // کارشناس ویزاپیک
                    //12144
                    TicketMessage::query()
                        ->insert([
                            'ticket_id' => $ticketID,
                            'user_id' => $apply->operator_id ? $apply->operator_id : 12144,
                            'role' => TicketConstant::TicketMessageRole_Support,
                            'content' => $message,
                            'is_read' => 0,
                            'is_sent_alert' => 0,
                        ]);

                }


            }
        }
    }

}
