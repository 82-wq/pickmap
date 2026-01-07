<?php

namespace App\Console\Commands;


use App\Constants\TicketConstant;
use App\Http\Controllers\FarazSMS;
use App\Http\Controllers\VisaPickMailSender;
use App\Models\Ticket;
use App\Models\TicketMessage;
use App\Models\User;
use App\Notifications\FirebaseNotification;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Notification;

class TicketSendAlert extends Command
{

    protected $signature = 'ticket:send-alert';
    protected $description = 'Send ticket alerts';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {

        $ticketMessages = TicketMessage::where(
            ['is_sent_alert' => 0, 'role' => TicketConstant::TicketMessageRole_Support])
            ->limit(30)->get();

        if(sizeof($ticketMessages) > 0){
            foreach ($ticketMessages as $TM){
                $ticket = Ticket::where(['id' => $TM->ticket_id])->first();
                $ticket_title = 'پیام جدید در تیکت';
                $ticket_description = 'پیام جدید در تیکت شماره: ' . $ticket->ticket_number;
                $user = User::query()->where(['id' => $ticket->user_id])->first();
                if (!empty($user)) {
                    //send sms
                    if (!empty($user->mobile)) {
                        $FarazSMS = new FarazSMS;
                        $FarazSMS->SendByPattern(
                            [$user->mobile],
                            'CreateTicketMessage',
                            ['ticket_number' => (string)$ticket->ticket_number]
                        );
                    }

                    $update = TicketMessage::where(['id' => $TM->id])->update(['is_sent_alert' => 1]);



                    //send email
                    if (!empty($user->email)) {

                            $email = new VisaPickMailSender;
                            $email->SendByEmailAddresses(
                                [$user->email],
                                'ticket',
                                ['ticket_number' => $ticket->ticket_number]);


                    }

                    //send notification
                    $UserTokens = DB::table('personal_access_tokens')
                        ->where(['tokenable_type' => 'App\Models\User', 'tokenable_id' => $user->id])
                        ->whereNotNull('notification_token')
                        ->pluck('notification_token')
                        ->toArray();
                    if (!empty($UserTokens)) {
                        Notification::sendNow(null, new FirebaseNotification($UserTokens, $ticket_title, $ticket_description));
                    }

                    //Log::info('DONE: '. $TM->id);
                }
            }
        }
    }
}
