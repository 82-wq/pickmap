<?php

namespace App\View\Components;

use App\Models\Apply;
use App\Models\User;
use Illuminate\View\Component;

class selectUserIdFitlterByVisaId2 extends Component
{
    public $id = 'user_id';
    public $name = 'user_id';
    public $class = '';
    public $visaId;
    public $filter = false;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($filter, $visaId, $name = 'user_id', $id = 'user_id', $class = '')
    {
        $this->visaId = $visaId;
        $this->filter = $filter;
        $this->class = $class ? $class : '';
        $this->name = $name ? $name : 'user_id';
        $this->id = $id ? $id : ($name ? $name : 'user_id');
    }

    public function userList()
    {
        $applyIds = Apply::query()->where(['visa_id' => $this->visaId])->pluck('user_id')->toArray();
        return User::query()->whereIn('id', $applyIds)->get();
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.select-user-id-fitlter-by-visa-id');
    }
}
