<?php

namespace App\View\Components;

use App\Models\Lineup;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class ApplyLineupSelect extends Component
{
    public $applyID;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($applyID)
    {
        $this->applyID = $applyID;
    }

    public function LineupList()
    {
        $applyId =  $this->applyID;
        $lineup = Lineup::query()->with([
            'apply' => function ($q) use ($applyId) {
                $q->where('apply_id', $applyId);
            }
        ])->orderBy('name')->get();
        return $lineup;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return View|Closure|string
     */
    public function render()
    {
        return view('components.apply-lineup-select');
    }
}
