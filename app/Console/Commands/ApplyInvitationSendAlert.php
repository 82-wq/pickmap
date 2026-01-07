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

class ApplyInvitationSendAlert extends Command
{

    protected $signature = 'applyInvitation:send-alert';
    protected $description = 'Send apply invitation deadline of appraiser organization comment date  alerts';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $now = Carbon::now();


        $list = Invitation::query()
            ->whereNotNull('appraiser_organization_comment_date')
            ->with(['apply'])
            ->get();
        if (sizeof($list) > 0) {
            foreach ($list as $invitation) {
                $deadline = Carbon::parse($invitation->appraiser_organization_comment_date);
                $diffDays = $now->diffInDays($deadline, false);
                $this->handleNormalDeadline($invitation, $diffDays);

            }
        }


        $list2 = Invitation::query()
            ->whereNotNull('appraiser_organization_comment_deadline_date')
            ->with(['apply'])
            ->get();

        if (sizeof($list2) > 0) {
            foreach ($list2 as $invitation) {
                $deadline = Carbon::parse($invitation->appraiser_organization_comment_deadline_date);
                $diffDays = $now->diffInDays($deadline, false);
                $this->handleNormalDeadline($invitation, $diffDays);
            }
        }


    }


    protected function handleNormalDeadline($data, $diffDays)
    {
        // ارسال نوتیف یک هفته قبل برای کارشناس
        if ($diffDays === 7) {
            if(!empty($data->apply))
                $this->sendAlert($data->apply->operator_id, $data);
            if(!empty($data->apply))
                $this->generateActionPlan($data->apply->operator_id,$data);

            // ارسال نوتیف برای آقای شجاع
            $this->sendAlert(11869, $data);
            $this->generateActionPlan(11869,$data);
        }

        if ($diffDays === 3) {
            if(!empty($data->apply))
                $this->sendAlert($data->apply->operator_id, $data);
            if(!empty($data->apply))
                $this->generateActionPlan($data->apply->operator_id,$data);

            // ارسال نوتیف برای آقای شجاع
            $this->sendAlert(11869, $data);
            $this->generateActionPlan(11869,$data);
        }
    }


    private function sendAlert($operator_id, $data)
    {
        $user = User::query()->where(['id' => $data->user_id])->first();
        $operator = User::query()->where(['id' => $operator_id])->first();
        if (!empty($user)) {
            $title = 'یادآوری ددلاین کامنت ایالت برای ' . $user->fullname;
            $content = 'ددلاین کامنت ایالت برای ' . $user->fullname . ' تاریخ ' . Carbon::parse($data->appraiser_organization_comment_date)->format("Y/m/d") . ' می‌باشد.';
            $link = url('/applies') . '/' . $data->apply_id . '?section=invitation-V2&visa_id=' . $data->visa_id . '&user_id=' . $data->user_id . '&apply_id=' . $data->apply_id;

            UserNotifications::query()
                ->insert(
                    [
                        'user_id' => $operator_id,
                        'title' => $title,
                        'content' => $content,
                        'link' => $link,
                        'is_read' => 0,
                    ]
                );


            //send email
            if (!empty($operator->email)) {
                $email = new VisaPickMailSender;
                $email->SendByEmailAddresses(
                    [$operator->email],
                    'apply_invitation_state',
                    [
                        'full_name' => $user->full_name,
                        'state_comment_deadline' => $data->appraiser_organization_comment_date,
                        'link' => $link,
                    ]);
            }


        }
    }

    private function generateActionPlan($OperatorID,$data) {
        $client = User::query()->where(['id' => $data->user_id])->first();
        // کارشناس ویزاپیک
        $user = User::query()->where(['id' => 12144])->first();
        $apply = Apply::query()->where(['id' => $data->apply_id])->first();

        $description = 'ددلاین کامنت ایالت برای ';
        $description .= $client->full_name;
        $description .= ' تاریخ ';
        $description .= Carbon::parse($data->appraiser_organization_comment_date)->format("Y/m/d");
        $description .= ' می‌باشد.';

        // action plan
        $action = ActionPlan::create([
                                         'apply_id' => $data->apply_id,
                                         'client_id' => $data->user_id,
                                         'description' => $description,
                                         'type' => ActionPlanConstant::TYPE_Deadline_for_comment_by_the_evaluating_organization,
                                         'priority' => 'medium',
                                         'deadline_date' => Carbon::parse($data->appraiser_organization_comment_date)->format("Y-m-d H:i:s"),
                                         'creator_id' => $user->id
                                     ]);

        // 251:MR Shoja
        $assignees = array_unique([$user->id, $OperatorID]);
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
