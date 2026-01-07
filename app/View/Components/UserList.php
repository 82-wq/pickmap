<?php

namespace App\View\Components;

use App\Models\User;
use Illuminate\View\Component;

class UserList extends Component
{
    public $filter = false;
    public $multiple = false;
    public $selectClass = false;
    public $class = false;
    public $getAdmins = false;
    public $id = 'user_id';
    public $name = 'user_id';
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($filter,$multiple = null,$getAdmins = false,$selectClass='',$class='',$id="user_id",$name="user_id")
    {
        $this->filter = $filter;
        $this->multiple = $multiple ? $multiple : null;
        $this->getAdmins = $getAdmins ? true : false;
        $this->selectClass = $selectClass ? $selectClass : '';
        $this->class = $class ? $class : '';
        $this->name = $name ? $name : 'user_id';
        $this->id = $id ? $id : ($name ? $name : 'user_id');
    }

    public function userList()
    {

        //if $getAdmins == true get admin list
        $users = User::select(['id','first_name','last_name','en_last_name','en_first_name','avatar','national_code'])->orderBy('id', 'ASC')->get();
        return $users;
    }
    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.user-list');
    }
}
