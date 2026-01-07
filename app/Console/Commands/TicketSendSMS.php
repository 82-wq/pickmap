<?php

namespace App\Console\Commands;


use App\Http\Controllers\Api\VisapickGravityForm\GFGetEntriesController;
use App\Http\Controllers\FarazSMS;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class TicketSendSMS extends Command
{

    protected $signature = 'TicketSendSMS';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $ticket = Ticket::where(['is_sent_sms' => 0])->first();
        if ($ticket) {
            $user = User::query()->where(['id' => $ticket->user_id])->get(['id', 'mobile', 'country_code']);
            $country_code = $user->country_code;
            $mobile = $user->mobile;
            if (!empty($mobile)) {
                $FarazSMS = new FarazSMS;
                $FarazSMS->SendByPattern(
                    [$mobile],
                    'CreateTicketMessage',
                    ['ticket_number' => (string)$ticket->ticket_number]
                );
            }
            $ticket->update(['is_sent_sms'=>1]);
        }
    }
}
