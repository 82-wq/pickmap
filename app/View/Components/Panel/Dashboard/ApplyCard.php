<?php

namespace App\View\Components\Panel\Dashboard;

use App\Models\UserStructure;
use Illuminate\View\Component;
use function MakeObject;
use function request;
use function view;

class ApplyCard extends Component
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
        $List = UserStructure::Filter(request(),['id','status','apply_id','user_id'])->get();
        $all = $List->count();
        $new = $List->where('status','waiting')->count();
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
        return view('panel.dashboard.apply-card', ['result' => $result]);
    }
}
