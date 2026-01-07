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

class ApplyAssessmentSendAlert extends Command
{

    protected $signature = 'applyAssessment:send-alert';
    protected $description = 'Send apply assessment deadline of appraiser organization comment date  alerts';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $now = Carbon::now();

        $list = ApplyAssessment::query()
            ->whereNotNull('appraiser_organization_comment_date')
            ->with(['apply'])
            ->get();

        if (sizeof($list) > 0) {
            foreach ($list as $assessment) {
                $deadline = Carbon::parse($assessment->appraiser_organization_comment_date);
                $diffDays = $now->diffInDays($deadline, false);
                $isShortDeadline = $now->diffInHours($deadline) <= 48;

                // برای ددلاین‌های کوتاه (48 ساعته)
                if ($isShortDeadline) {
                    $this->handleShortDeadline($assessment, $deadline);
                    continue;
                }

                // برای ددلاین‌های معمولی
                $this->handleNormalDeadline($assessment, $diffDays);

            }
        }

    }


    protected function handleShortDeadline($assessment, $deadline)
    {
        $now = Carbon::now();
        $hoursLeft = $now->diffInHours($deadline, false);

        // ارسال نوتیف 24 ساعت قبل برای هر دو نفر
        if ($hoursLeft <= 24 && $hoursLeft > 0) {
            if(!empty($assessment->apply))
                $this->sendAlert($assessment->apply->operator_id, $assessment);
            $this->sendAlert(251, $assessment);

            if(!empty($assessment->apply))
                $this->generateActionPlan($assessment->apply->operator_id,$assessment);
            $this->generateActionPlan(251,$assessment);
        }
    }

    protected function handleNormalDeadline($assessment, $diffDays)
    {
        // ارسال نوتیف یک هفته قبل برای کارشناس
        if ($diffDays === 7) {
            if(!empty($assessment->apply))
                $this->sendAlert($assessment->apply->operator_id, $assessment);
            if(!empty($assessment->apply))
                $this->generateActionPlan($assessment->apply->operator_id,$assessment);

        }

        // ارسال نوتیف 3 روز قبل برای آقای شجاع
        if ($diffDays === 3) {
            $this->sendAlert(251, $assessment);
            $this->generateActionPlan(251,$assessment);
        }
    }


    private function sendAlert($userID, $assessment)
    {
        $user = User::query()->where(['id' => $userID])->first();
        if (!empty($user)) {
            $title = 'یادآوری ددلاین کامنت سازمان ارزیاب برای ' . $user->fullname;
            $content = 'ددلاین کامنت سازمان ارزیاب برای ' . $user->fullname . ' تاریخ ' . Carbon::parse($assessment->appraiser_organization_comment_date)->format("Y/m/d") . ' می‌باشد.';
            $link = url('/applies') . '/' . $assessment->apply_id . '?section=apply-assessment&visa_id=' . $assessment->visa_id . '&user_id=' . $assessment->user_id . '&apply_id=' . $assessment->apply_id;
            UserNotifications::query()
                ->insert(
                    [
                        'user_id' => $userID,
                        'title' => $title,
                        'content' => $content,
                        'link' => $link,
                        'is_read' => 0,
                    ]
                );


            //send email
            if (!empty($user->email)) {
                $email = new VisaPickMailSender;
                $email->SendByEmailAddresses(
                    [$user->email],
                    'apply_assessment',
                    [
                        'full_name' => $user->full_name,
                        'assessment_deadline' => $assessment->appraiser_organization_comment_date,
                        'link' => $link,
                    ]);
            }


            //action plan


            //send sms
            //            if (!empty($user->mobile)) {
            //                $FarazSMS = new FarazSMS;
            //                $FarazSMS->SendByPattern(
            //                    [$user->mobile],
            //                    'CreateTicketMessage',
            //                    ['ticket_number' => (string)$ticket->ticket_number]
            //                );
            //            }

            //send notification
            //            $UserTokens = DB::table('personal_access_tokens')
            //                ->where(['tokenable_type' => 'App\Models\User', 'tokenable_id' => $user->id])
            //                ->whereNotNull('notification_token')
            //                ->pluck('notification_token')
            //                ->toArray();
            //            if (!empty($UserTokens)) {
            //                try {
            //                    Notification::sendNow(null, new FirebaseNotification($UserTokens, $ticket_title, $ticket_description));
            //                }catch (\Exception $e){
            //
            //                }
            //            }
        }
    }

    private function generateActionPlan($TOUSERID,$assessment) {
        $client = User::query()->where(['id' => $assessment->user_id])->first();
        // کارشناس ویزاپیک
        $user = User::query()->where(['id' => 12144])->first();
        $apply = Apply::query()->where(['id' => $assessment->apply_id])->first();

        $description = 'ددلاین کامنت سازمان ارزیاب برای ';
        $description .= $client->full_name;
        $description .= ' تاریخ ';
        $description .= $assessment->appraiser_organization_comment_date;
        $description .= ' می‌باشد.';

        // action plan
        $action = ActionPlan::create([
                                         'apply_id' => $assessment->apply_id,
                                         'client_id' => $assessment->user_id,
                                         'description' => $description,
                                         'type' => ActionPlanConstant::TYPE_Deadline_for_comment_by_the_evaluating_organization,
                                         'priority' => 'medium',
                                         'deadline_date' => Carbon::parse($assessment->appraiser_organization_comment_date)->format("Y-m-d H:i:s"),
                                         'creator_id' => $user->id
                                     ]);

        // 251:MR Shoja
        $assignees = array_unique([$user->id, $TOUSERID]);
        foreach ($assignees as $assignee) {
            // action plan user
            DB::table('action_plan_user')->insert([
                                                      'action_plan_id' => $action->id,
                                                      'user_id' => $assignee,
                                                      'type' => $assignee === $user->id ? 'creator' : 'assignee',
                                                      'created_at' => Carbon::now(),
                                                      'updated_at' => Carbon::now()
                                                  ]);
            ActionPlanNotification::create([
                                               'action_plan_id' => $action->id,
                                               'user_id' => $assignee,
                                               'action_plan_user_id' => $assignee,
                                               'operator_id' => $user->id,
                                               'is_read' => $assignee === $user->id ? 1 : 0,
                                               'type' => $assignee === $user->id ? 'create' : 'add_user',
                                           ]);
        }
    }
}
