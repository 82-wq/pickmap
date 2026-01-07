<?php

namespace App\View\Components\Panel\Dashboard;

use App\Models\Address;
use Illuminate\View\Component;
use function MakeObject;
use function request;
use function view;

class AddressCard extends Component
{


    public function Calculations()
    {
        $List = Address::Filter(request())->get();
        $all = $List->count();
        $new = $List->where('status','waiting')->count();
        return MakeObject(['all' => $all,'new'=>$new]);
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        $result = $this->Calculations();
        return view('panel.dashboard.address-card', ['result' => $result]);
    }
}
