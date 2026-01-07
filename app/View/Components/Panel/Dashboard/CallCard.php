<?php

namespace App\View\Components\Panel\Dashboard;

use App\Models\Call;
use Carbon\Carbon;
use Illuminate\View\Component;
use function request;
use function view;

class CallCard extends Component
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

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        $to_date = Carbon::now()->addWeeks(1)->format('Y-m-d H:i:s');
        $List = Call::Filter(request())->get();
        $all = $List->count();
        $new = $List->where('is_call',0)->where('date','<',$to_date)->count();
        $progressbar = (int)((100 - (($new * 100) / ($all > 0 ? $all : 1))));
        return view('panel.dashboard.call-card',['all' => $all,'new'=>$new,'progressbar'=>$progressbar]);
    }
}
