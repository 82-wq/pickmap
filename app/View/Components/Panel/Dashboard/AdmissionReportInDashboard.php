<?php

namespace App\View\Components\Panel\Dashboard;

use App\Constants\AdmissionConstant;
use App\Models\Admission;
use Illuminate\View\Component;

class AdmissionReportInDashboard extends Component
{
    public $list;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->list = Admission::query()
            ->where([
                //'follow_up_status' => AdmissionConstant::FOLLOW_UP_STATUS_NOT_TRACKED,
                'offer_status' => 'Visa granted'])
            ->whereNull('end_date')
//            ->whereNotNull('date_of_visa_grant')
//            ->whereIn('followup_status', ['Awaiting action', 'in progress'])
            ->with(['user', 'apply','institute'])
            ->select(['id', 'user_id', 'apply_id', 'visa_id', 'date_of_visa_grant', 'follow_up_status','followup_status', 'deletion_and_addition_date', 'priority', 'start_term_year', 'start_term','institute','agent','sub_agent'])
            ->orderBy('date_of_visa_grant', 'DESC')
            ->get();
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('panel.dashboard.admission-report-in-dashboard', ['list' => $this->list]);
    }
}
