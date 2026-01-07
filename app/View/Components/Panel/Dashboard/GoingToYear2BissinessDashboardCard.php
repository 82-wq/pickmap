<?php

namespace App\View\Components\Panel\Dashboard;

use App\Models\ApplyLineup;
use App\Traits\MakeActiveButtonTrait;
use Carbon\Carbon;
use Illuminate\View\Component;
use function request;
use function view;

class GoingToYear2BissinessDashboardCard extends Component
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
        $current_date = Carbon::now()->days(-90);
        $result = ApplyLineup::Filter(request())
            ->where(['lineup_id' => 9])
            ->where('date', "<=" ,$current_date)
            ->whereNull('done_date')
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
        return view('panel.dashboard.GoingToYear2BissinessDashboardCard');
    }
}
