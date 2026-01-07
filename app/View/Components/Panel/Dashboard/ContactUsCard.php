<?php

namespace App\View\Components\Panel\Dashboard;

use App\Models\Contactus;
use Illuminate\View\Component;
use function request;
use function view;

class ContactUsCard extends Component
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
        $List = Contactus::Filter(request())->get();
        $all = $List->count();
        $new = $List->where('status','New')->count();
        $progressbar = (int)((100 - (($new * 100) / ($all > 0 ? $all : 1))));
        return view('panel.dashboard.contact-us-card',['all' => $all,'new'=>$new,'progressbar'=>$progressbar]);
    }
}
