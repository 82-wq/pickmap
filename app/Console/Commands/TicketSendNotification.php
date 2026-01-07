<?php

namespace App\Console\Commands;


use App\Http\Controllers\Api\VisapickGravityForm\GFGetEntriesController;
use App\Http\Controllers\FarazSMS;
use App\Http\Controllers\VisaPickMailSender;
use App\Models\Ticket;
use App\Models\User;
use App\Notifications\FirebaseNotification;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Notification;

class TicketSendNotification extends Command
{

    protected $signature = 'TicketSendNotification';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $ticket = Ticket::where(['is_sent_notification' => 0])->first();
        if ($ticket) {
            $ticket_title = 'پیام جدید در تیکت';
            $ticket_description = 'پیام جدید در تیکت شماره: ' . $ticket->ticket_number;
            $UserTokens = DB::table('personal_access_tokens')
                ->where(['tokenable_type' => 'App\Models\User', 'tokenable_id' => $ticket->user_id])
                ->whereNotNull('notification_token')
                ->pluck('notification_token')
                ->toArray();
            if (!empty($UserTokens)) {
                Notification::sendNow(null, new FirebaseNotification($UserTokens, $ticket_title, $ticket_description));
            }
            $ticket->update(['is_sent_notification'=>1]);
        }
    }
}
