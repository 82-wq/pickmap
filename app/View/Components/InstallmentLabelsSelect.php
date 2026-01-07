<?php

namespace App\View\Components;

use App\Models\InstallmentLabels;
use Illuminate\View\Component;

class InstallmentLabelsSelect extends Component
{
    /**
     * Create a new component instance.
     *
     * @return void
     */
    protected $selected;
    protected $id;
    protected $name;
    protected $label;

    public function __construct(
        $selected = null,
        $id = 'installment_label',
        $name = 'installment_label',
        $label='')
    {
        $this->selected = $selected?:null;
        $this->id = $id?$id.rand(11111,99999):'installment_label'.rand(11111,99999);
        $this->name = $name?:$name;
        $this->label = $label?:$label;
    }


    public function InstallmentLabelsList()
    {
        return InstallmentLabels::query()->pluck('title')->toArray();
    }
    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.installment-labels-select',[
            'label' => $this->label,
            'name' => $this->name,
            'id' => $this->id,
        ]);
    }
}
