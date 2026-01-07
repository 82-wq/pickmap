<?php

namespace App\View\Components;

use App\Models\User;
use Illuminate\View\Component;

class UserListWithAvatar extends Component
{
    public $selected;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($selected = null)
    {
        $this->selected = $selected;
    }


    public function userList()
    {
        $users = User::query()->orderBy('id', 'ASC')->get();
        return $users;
    }
    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.user-list-with-avatar');
    }
}
