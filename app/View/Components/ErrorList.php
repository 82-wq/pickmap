<?php

namespace App\View\Components;

use App\Models\Apply;
use App\Models\Document;
use App\Models\Error;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\Component;

class ErrorList extends Component
{
    public $id;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($id = 'my_multi_select_error')
    {
        $this->id = $id;
    }

    public function errorList()
    {
        $list = Error::query()->get();
        return $list;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.error-list');
    }
}
