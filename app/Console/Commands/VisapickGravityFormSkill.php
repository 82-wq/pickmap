<?php

namespace App\Console\Commands;


use App\Http\Controllers\Api\VisapickGravityForm\GFGetEntriesController;
use App\Http\Controllers\FarazSMS;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class VisapickGravityFormSkill extends Command{

    protected $signature = 'GFGetEntries:get';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $call = new GFGetEntriesController;
        $call->getFormEntries(88);
        $FarazSMS = new FarazSMS;
        $FarazSMS->SendByPattern(
            ['09222024026'],
            'LoginSendVerificationCode',
            ['verification-code' => 111111]
        );
    }
}
