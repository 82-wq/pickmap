<?php

namespace App\Console\Commands;


use App\Http\Controllers\Api\VisapickGravityForm\GFGetEntriesController;
use App\Http\Controllers\FarazSMS;
use App\Http\Controllers\VisaPickMailSender;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class TicketSendEmail extends Command
{

    protected $signature = 'TicketSendEmail';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $ticket = Ticket::where(['is_sent_email' => 0])->first();
        if ($ticket) {
            $user = User::query()->where(['id' => $ticket->user_id])->get(['id', 'email']);
            $email = $user->email;
            if (!empty($email)) {
                $email = new VisaPickMailSender;
                $email->SendByEmailAddresses([$email], 'ticket', ['ticket_number' => $ticket->ticket_number]);
            }
            $ticket->update(['is_sent_email'=>1]);
        }
    }
}
