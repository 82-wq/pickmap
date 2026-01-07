<?php

namespace App\View\Components;

use App\Models\User;
use Illuminate\View\Component;

class AdminUserList extends Component
{
    public $filter = false;
    public $multiple = false;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($filter,$multiple = null)
    {
        $this->filter = $filter;
        $this->multiple = $multiple ? $multiple : null;
    }

    public function userList()
    {
        $users = User::Filter(request())->orderBy('id', 'ASC')->get();
        return $users;
    }
    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.admin-user-list');
    }
}
