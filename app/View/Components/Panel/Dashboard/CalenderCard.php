<?php

namespace App\View\Components\Panel\Dashboard;

use App\Models\ApplyLineup;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use function request;
use function view;

class CalenderCard extends Component
{

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct()
    {
    }

    public function list()
    {
        $from_date = Carbon::now()->addWeeks(-20)->format('Y-m-d');
        $to_date = Carbon::now()->addWeeks(20)->format('Y-m-d');
        $calendar = ApplyLineup::Filter(request())->whereBetween('date', [
            $from_date,
            $to_date
        ])->with(['lineup','apply'])->orderBy('date', 'DESC')->get();
        $data = array();

//        foreach ($calendar as $key => $value) {
//            $start = !empty($value->date) ? Carbon::createFromFormat('Y-m-d H:i:s', $value->date)->format('Y-m-d\TH:i:s') : '';
//            //$end = !empty($value->to_date) ? Carbon::createFromFormat('Y-m-d H:i:s', $value->to_date)->format('Y-m-d\TH:i:s') : '';
//            $color = 'rgb(241, 85, 108)';
//            $user_name = !empty($value->apply->user) ? $value->apply->user->full_name : '';
//            $lineup_name = !empty($value->lineup) ? $value->lineup->full_name : '';
//            $title = $lineup_name . ' | '.$user_name;
//
//            $url = !empty($value->apply) ? route('applylineups.index').'?apply_id='.$value->apply->id : '#';
//            $data[] = ['title' => $title, 'start' => $start, 'color' => $color,'url'=>$url];
//        }
        return $data;
    }
    /**
     * Get the view / contents that represent the component.
     *
     * @return View|\Closure|string
     */
    public function render()
    {
        return view('panel.dashboard.calender-card');
    }

}
