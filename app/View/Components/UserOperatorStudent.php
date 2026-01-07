<?php

namespace App\View\Components;

use App\Models\User;
use Illuminate\View\Component;

class UserOperatorStudent extends Component
{
    public $roles;
    public $selected;
    public $id;
    public $name;
    public $label;
    public $required;
    public $placeholder;

    /**
     * Create a new component instance.
     * @param String $role
     * @return void
     */
    public function __construct($selected = null,$name = 'user_operator_student_id',$id= 'user_operator_student_id',$label = 'Choose operator',$required=false,$placeholder='Please choose')
    {
        $this->selected = $selected;
        $this->name = $name;
        $this->id = $id;
        $this->label = $label;
        $this->required = $required;
        $this->placeholder = $placeholder;
    }

    public function userList()
    {
        $roleArray = ['operatorStudent','executionAgentStudent&Operator','executionAgentStudent','executionAgentSkill&Student'];
        $users = User::whereHas('roles', function ($q) use ($roleArray) {
            $q->whereIn('name', $roleArray);
        })->orderBy('id', 'ASC')->get();
        return $users;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.user-operator-student');
    }
}
