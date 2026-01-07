<?php

namespace App\View\Components\Panel\Dashboard;

use App\Models\ApplyLineup;
use App\Traits\MakeActiveButtonTrait;
use Carbon\Carbon;
use Illuminate\View\Component;
use function request;
use function view;

class ExpiredVisa188DashboardCard extends Component
{
    use MakeActiveButtonTrait;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    public function Calculations()
    {
        $current_date = Carbon::now()->days(+90);
        $result = ApplyLineup::Filter(request())
            ->where(['lineup_id' => 11])
            ->where('date', "<=" ,$current_date)
            ->where('date', ">=" ,Carbon::now()->days(-90))
            ->whereNull('done_date')
            ->whereHas('apply', function ($query) {
                $query->whereIn('status',['in_progress','pend']);
            })
            ->with([
                'apply' => function ($q) {
                    $q->with([
                        'user',
                    ]);
                }])
            ->orderBy('date', 'ASC')
            ->get();
        return $result;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('panel.dashboard.ExpiredVisa188DashboardCard');
    }
}
