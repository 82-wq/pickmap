<?php

namespace App\View\Components;

use Illuminate\View\Component;

class JobCodesListSelect extends Component
{
    protected $id;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($id = 'job_code_id')
    {
        $this->id = $id;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.job-codes-list-select',['id'=> $this->id]);
    }
}
