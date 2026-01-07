<?php

namespace App\View\Components\Panel\Dashboard;

use App\Models\Introduction;
use Illuminate\View\Component;
use function view;

class IntroductionCard extends Component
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
        $List = Introduction::Filter(request())->get();
        $all = $List->count();
        $new = $List->where('status','processing')->count();
        $progressbar = (int)((100 - (($new * 100) / ($all > 0 ? $all : 1))));
        return MakeObject(['all' => $all,'new'=>$new,'progressbar'=>$progressbar]);
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        $result = $this->Calculations();
        return view('panel.dashboard.introduction-card', ['result' => $result]);
    }
}
