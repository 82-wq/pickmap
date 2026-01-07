<?php

namespace App\Console\Commands;


use App\Constants\ActionPlanConstant;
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

class ApplyContractAlert extends Command
{

    protected $signature = 'applyContract:send-alert';
    protected $description = 'Send apply Contract deadline of by months alerts';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $today = Carbon::today();
        $targetDates = [
            $today->copy()->addMonths(1)->toDateString(),
            $today->copy()->addMonths(2)->toDateString(),
            $today->copy()->addMonths(3)->toDateString(),
        ];

        $invitations = Invitation::query()->whereNull('first_invitation_date')->pluck('apply_id')->toArray();

        if(!empty($invitations)){
            $records = Apply::query()
                ->whereIn('id',$invitations)
                ->where(['visa_id'=>6])
//                ->where(function ($q) use ($targetDates) {
//                $q->whereNotNull('contract_renewal_end_date')
//                    ->whereIn('contract_renewal_end_date', $targetDates);
//            })->orWhere(function ($q) use ($targetDates) {
//                $q->whereNull('contract_renewal_end_date')
//                    ->whereIn('contract_end_date', $targetDates);
//            })

                ->where(function ($q) use ($targetDates) {
                    $q->where(function ($q2) use ($targetDates) {
                        $q2->whereNotNull('contract_renewal_end_date')
                            ->whereIn('contract_renewal_end_date', $targetDates);
                    })->orWhere(function ($q2) use ($targetDates) {
                        $q2->whereNull('contract_renewal_end_date')
                            ->whereIn('contract_end_date', $targetDates);
                    });
                })->get();

            if (sizeof($records) > 0) {
                foreach ($records as $apply) {
                    $finalDate = $apply->contract_renewal_end_date ?? $apply->contract_end_date;
                    $finalDateCarbon = Carbon::parse($finalDate);

                    $diffInMonths = $today->diffInMonths($finalDateCarbon, false);

                    $title = 'تمدید قرارداد با ویزاپیک';
                    $message = $this->generateTicketMessageContent($diffInMonths);

                    if ($message) {
                        $ticketID = Ticket::query()
                            ->insertGetId([
                                'user_id' => $apply->user_id,
                                'apply_id' => $apply->id,
                                'subject' => $title,
                                'department' => TicketConstant::Department_Executive,
                                'priority' => TicketConstant::Priority_High,
                                'ticket_number' => generateTicketNumber(),
                                'status' => TicketConstant::Status_Closed,
                                'client_can_send_file' => 0,
                                'creator_id' => $apply->operator_id,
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


                    $user = User::query()->where(['id' => $apply->user_id])->first();
                    if (!empty($user)) {
                        //send sms
                        if (!empty($user->mobile)) {
                            $FarazSMS = new FarazSMS;
                            $FarazSMS->SendByPattern(
                                [$user->mobile],
                                'ApplyContractAlert',
                                ['months' => (string) $diffInMonths]
                            );
                        }
                    }
                }
            }
        }

    }


    private function generateTicketMessageContent($diffInMonths)
    {
        $message = null;
        if ($diffInMonths == 3) {
            $message = "
                    <p>احتراماً به اطلاع می‌رسد که تا ۳ ماه آینده مدت قرارداد شما با ویزاپیک به پایان خواهد رسید. برای دریافت اطلاعات بیشتر با ما در ارتباط باشید.</p>
                    ";
        } elseif ($diffInMonths == 2) {
            $message = "
                        <p>احتراماً به اطلاع می‌رسد که تا ۲ ماه آینده مدت قرارداد شما با ویزاپیک به پایان خواهد رسید. لطفا نسبت به تمدید قرارداد خود اقدام فرمایید.</p>
                        <p>بعد از پایان مدت دو سال قرارداد، نیاز به تمدید قرارداد می‌باشد.</p>
                        <p>برای دریافت اطلاعات بیشتر با ما در ارتباط باشید.</p>

                        ";
        } elseif ($diffInMonths == 1) {
            $message = "
                             <p>احتراماً به اطلاع می‌رسد که تا یک ماه آینده مدت قرارداد شما با ویزاپیک به پایان خواهد رسید. لطفاً در صورت نیاز به ادامه خدمات، نسبت به تمدید قرارداد خود اقدام فرمایید. در غیراین‌صورت، دسترسی شما به اپلیکیشن پیک‌مپ به‌صورت اتوماتیک مسدود می‌شود. </p>
                             <p>برای تمدید قرارداد یا دریافت اطلاعات بیشتر، با ما در ارتباط باشید.</p>
                             ";
        }
        return $message;
    }
}
