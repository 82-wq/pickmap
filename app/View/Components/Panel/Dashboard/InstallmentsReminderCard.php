<?php

namespace App\View\Components\Panel\Dashboard;

use App\Models\Installment;
use Carbon\Carbon;
use Illuminate\View\Component;
use function view;

class InstallmentsReminderCard extends Component
{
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
        $current_date = Carbon::now()->days(-1);
        $current_date_plusMonth = Carbon::now()->addMonths(2);
        $result = Installment::query()->whereBetween('reminder_date',[$current_date,$current_date_plusMonth])->with(['user','apply'])->get();
        return $result;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('panel.dashboard.installments-reminder-card');
    }
}
