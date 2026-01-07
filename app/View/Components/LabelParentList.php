<?php

namespace App\View\Components;

use App\Models\Label;
use Illuminate\View\Component;

class LabelParentList extends Component
{

    private $visaId;
    private $id;
    private $name;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($visaId,$name='parent_id',$id='parent_id')
    {
        $this->visaId = $visaId;
        $this->name = $name;
        $this->id = $id;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.label-parent-list',['name'=>$this->name,'id'=>$this->id,'visaId'=>$this->visaId]);
    }
}
