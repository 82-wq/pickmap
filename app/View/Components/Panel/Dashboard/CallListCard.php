<?php

namespace App\View\Components\Panel\Dashboard;

use Illuminate\View\Component;
use function view;

class CallListCard extends Component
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
        return view('panel.dashboard.call-list-card');
    }
}
