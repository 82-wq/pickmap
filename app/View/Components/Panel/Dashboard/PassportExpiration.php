<?php

namespace App\View\Components\Panel\Dashboard;

use App\Models\ApplyLineup;
use App\Models\User;
use Illuminate\View\Component;

class PassportExpiration extends Component
{

    public $passport_expired_at;
    public function __construct()
    {

//        $this->lineups= ApplyLineup::Filter(request())
//            ->whereDate("date", "<=", now()->addDays(90))
//            ->whereDate("date", ">=", now())
//            ->whereIn('lineup_id', [85])
//            ->with(['apply.user','apply.visa', 'lineup', 'user'])
//            ->orderBy('date')
//            ->get();
        $day30 = now()->addDays(30);
        $now = now();
        $this->passport_expired_at = User::query()
            ->select(['id','passport_expired_at','first_name','last_name'])
            ->whereDate("passport_expired_at", "<=",$day30 )
            ->whereDate("passport_expired_at", ">=", $now)
            ->orderBy('passport_expired_at','ASC')
            ->get();

    }

    public function render()
    {
        return view('panel.dashboard.passport-expiration');
    }

}
