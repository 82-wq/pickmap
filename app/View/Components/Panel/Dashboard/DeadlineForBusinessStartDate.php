<?php

namespace App\View\Components\Panel\Dashboard;

use App\Models\ApplyLineup;
use Carbon\Carbon;
use Illuminate\View\Component;
use function view;

class DeadlineForBusinessStartDate extends Component
{
    public function __construct()
    {
    }

    public function Calculations()
    {
        $nextMonth = Carbon::now()->addMonths(3);
        $result = ApplyLineup::where('lineup_id', 8)
            ->where('date', '<=', $nextMonth)
            ->whereNull('done_date')
            ->with(['apply' => function ($q) {
                    $q->with(['user']);
                }])
            ->orderBy('date', 'ASC')
            ->get();

        return $result;
    }

    public function render()
    {
        return view('panel.dashboard.deadline-for-business-start-date');
    }
}
