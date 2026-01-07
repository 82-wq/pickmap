<?php

namespace App\View\Components;

use App\Constants\RoleConstant;
use App\Models\User;
use Illuminate\View\Component;

class ActionPlanUserOperatorList extends Component
{
    public $filter = false;
    public $multiple = false;
    public $getAdmins = false;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($filter,$multiple = null,$getAdmins = false,$selectClass='')
    {
        $this->filter = $filter;
        $this->multiple = $multiple ? $multiple : null;
        $this->getAdmins = $getAdmins ? true : false;
    }

    public function userList()
    {
        $users = User::Filter(\request()->merge(['guard' => 'operators']))->get();
        return $users;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.action-plan-user-operator-list');
    }
}
