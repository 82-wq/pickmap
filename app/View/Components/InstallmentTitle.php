<?php

namespace App\View\Components;

use App\Constants\InstallmentConstant;
use Illuminate\View\Component;

class InstallmentTitle extends Component
{
    public $selected;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($selected = null)
    {
        $this->selected = $selected ? $selected : null;
    }

    public function titleList()
    {
        return InstallmentConstant::Title;
    }
    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.installment-title');
    }
}
