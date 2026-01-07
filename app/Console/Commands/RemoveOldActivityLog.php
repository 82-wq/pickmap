<?php

namespace App\Console\Commands;


use App\Constants\TicketConstant;
use App\Http\Controllers\FarazSMS;
use App\Http\Controllers\VisaPickMailSender;
use App\Models\ActivityLog;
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

class RemoveOldActivityLog extends Command
{

    protected $signature = 'activityLog:auto-remove';
    protected $description = 'remove activityLog older than 31 days';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {

        $DaysAgo = Carbon::now()->addDays(-62)->format('Y-m-d');
        ActivityLog::query()
            ->where('created_at','<',$DaysAgo)
            ->delete();
    }
}
