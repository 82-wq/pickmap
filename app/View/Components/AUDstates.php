<?php

namespace App\View\Components;

use App\Models\State;
use Illuminate\View\Component;

class AUDstates extends Component
{
    public $filter = false;
    public $selected = null;
    public $id;
    public $label;
    public $name;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($filter = false,$selected=null,$id = 'audStates_id',$name = 'audStates_id',$label = 'States of Australia')
    {
        $this->filter = $filter;
        $this->id = $id ? $id : $name;
        $this->label = $label;
        $this->name = $name;
        $this->selected = ($selected ? $selected : request()->get('audStates_id', '0'));
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */

    public function AUDStates()
    {
        $AUDStates = State::query()->where(['country_id'=>14])->select(['id','name'])->get();
        return $AUDStates;
    }

    public function render()
    {

        return view('components.a-u-dstates');
    }
}
