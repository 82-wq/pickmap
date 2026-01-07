<?php

namespace App\View\Components\Panel\Dashboard;

use App\Models\ApplyLineup;
use App\Models\User;
use Illuminate\View\Component;

class Over22Card extends Component
{

    public $applyLineups = [];
    public function __construct()
    {
        $this->applyLineups = ApplyLineup::Filter(request())
            ->whereNull("done_date")
            ->where('lineup_id', 86)
            ->with(['apply.user','apply.visa', 'lineup', 'user'])
            ->orderBy('date')
            ->get();
//        $day30 = now()->addDays(30);
//        $now = now();
//        $this->applyLineups = User::query()
//            ->select(['id','birth_date','first_name','last_name'])
//            ->whereDate("birth_date", "<=",$day30 )
//            ->whereDate("birth_date", ">=", $now)
//            ->orderBy('birth_date')
//            ->get();

        //بین 22 سال تا 20 روز بعد اون تاریخ
    }

    public function render()
    {
        return view('panel.dashboard.over22-card');
    }

}
