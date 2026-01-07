<?php

namespace App\View\Components;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\View\Component;

class UserListByRoleSelect extends Component
{
    public $roles;
    public $selected;
    public $id;
    public $name;
    public $title;
    public $required;
    public $styleFormGroup;

    /**
     * Create a new component instance.
     * @param String $role
     * @return void
     */
    public function __construct(
        $role,
        $selected = null,
        $name = 'audit_agent_id',
        $id = 'audit_agent_id',
        $title = 'Audit Agent',
        $required='false', $styleFormGroup='')
    {
        $this->roles = $role;
        $this->selected = $selected;
        $this->name = $name;
        $this->id = $id;
        $this->title = $title;
        $this->required = $required;
        $this->styleFormGroup = $styleFormGroup;
    }

    public function userList()
    {
        $roleArray = is_array($this->roles) ? $this->roles : [$this->roles];
        $users = User::whereHas('roles', function ($q) use ($roleArray) {
            $q->whereIn('name', $roleArray);
        })->orderBy('id', 'ASC')->get();
        return $users;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return View|\Closure|string
     */
    public function render()
    {
        return view('components.user-list-by-role-select');
    }
}
