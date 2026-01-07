<?php

namespace App\View\Components;

use App\Models\Lineup;
use Illuminate\View\Component;

class LineupSelect extends Component
{
    public $multiple;
    public $id;
    public $isArraySelect;
    public $selected;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($multiple = false,$id = 'lineup_id',$isArraySelect = false,$selected = null)
    {
        $this->multiple = $multiple ? $multiple : null;
        $this->id = $id;
        $this->isArraySelect = $isArraySelect;
        $this->selected = $selected;
    }

    public function LineupList()
    {
        $lineup = Lineup::orderBy('name')->get();
        return $lineup;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.lineup-select');
    }
}
