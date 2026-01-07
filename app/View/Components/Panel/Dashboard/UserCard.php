<?php

namespace App\View\Components\Panel\Dashboard;

use App\Models\User;
use Illuminate\View\Component;
use function request;
use function view;

class UserCard extends Component
{
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        $user = User::Filter(request())->count();
        return view('panel.dashboard.user-card',['user'=>$user]);
    }
}
