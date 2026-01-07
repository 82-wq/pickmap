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

class ApplyContractCloseApply extends Command
{

    protected $signature = 'applyContract:send-alert';
    protected $description = 'Send apply Contract deadline of by months alerts';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $yesterday = Carbon::today()->addDays(-1)->toDateString();

        $records = Apply::where(function ($q) use ($yesterday) {
            $q->whereNotNull('contract_renewal_end_date')
                ->whereDate('contract_renewal_end_date', $yesterday);
        })->orWhere(function ($q) use ($yesterday) {
            $q->whereNull('contract_renewal_end_date')
                ->whereDate('contract_end_date', $yesterday);
        })->get();

        if (sizeof($records) > 0) {
            foreach ($records as $apply) {
                $apply->update(['is_active'=>0,'contract_status' => 'terminated']);
            }
        }
    }

}
