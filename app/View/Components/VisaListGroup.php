<?php

namespace App\View\Components;

use App\Models\Visa;
use Illuminate\View\Component;

class VisaListGroup extends Component
{
    public $filter;
    public $multiple = false;
    public $selected;
    public $placeholder;
    public $isArraySelect;
    public $id;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($filter = false,$selected = null,$placeholder = 'Please choose',$id = 'visa_id',$multiple = null,$isArraySelect = false)
    {
        $this->filter = (bool)$filter;
        $this->placeholder = $placeholder;
        $this->id = $id;
        $this->selected = $selected ? $selected : request()->get('visa_id',null);
        $this->multiple = $multiple ? $multiple : null;
        $this->isArraySelect = $isArraySelect;
    }

    public function visaList()
    {
        $visas = Visa::query()->where(['status' => 'active'])
            ->orderBy('id', 'DESC')
            ->get()->groupBy('category_type');
        return $visas;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        $selected = $this->selected;
        return view('components.visa-list-group',['selected'=>$selected]);
    }
}
