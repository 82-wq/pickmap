<?php

namespace App\View\Components\Panel\Dashboard;

use App\Models\Apply;
use App\Models\Visa;
use Illuminate\View\Component;
use Illuminate\Support\Facades\View;

class ApplyChartCard extends Component
{
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct()
    {

    }

    public function Calculations()
    {
        $q = Apply::query()->select(['status','visa_id','id']);
        if (request()->is_chunk_apply) {
            $q->whereIn('id', request()->chunk_list_apply_all_ids);
        }
        $List = $q->get();

        $apply['all'] = $this->Apply($List);
        $apply['visa1'] = $this->Apply($List, 1);
        $apply['visa3'] = $this->Apply($List, 3);
        $apply['visa6'] = $this->Apply($List, 6);
        $apply['visa8'] = $this->Apply($List, 8);
        return $apply;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return View|\Closure|string
     */
    public function render()
    {
        $apply = $this->Calculations();
        return view('panel.dashboard.apply-chart-card', ['apply'=>$apply]);
    }

    public function Apply($List, $VisaId = 0)
    {
        $result = [];
        $colors = [];
        $collect = collect($List);

        if ($VisaId > 0) {
            $collect = $collect->where('visa_id', $VisaId);
        }

        $Total = $collect->count();
        $Open = $collect->where('status', 'open')->count();
        $Canceled = $collect->where('status', 'canceled')->count();
        $Granted = $collect->where('status', 'granted')->count();
        $Rejected = $collect->where('status', 'rejected')->count();

        if ($Open > 0) {
            array_push($colors, '#5471C5');
            $result["OpenApply"] = $Open;
        }
        if ($Canceled > 0) {
            array_push($colors, '#4cfdf3');
            $result["CanceledApply"] = $Canceled;
        }
        if ($Granted > 0) {
            array_push($colors, '#13d500');
            $result["GrantedApply"] = $Granted;
        }
        if ($Rejected > 0) {
            array_push($colors, '#f1556c');
            $result["RejectedApply"] = $Rejected;
        }

        $keys = collect($result)->keys()->map(function ($item) {
            return trans($item);
        });
        $values = collect($result)->values();

        $result["Total"] = $Total;
        $result["Keys"] = $keys;
        $result["Values"] = $values;
        $result["Colors"] = $colors;

        return $result;
    }

}
