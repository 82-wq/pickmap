<?php

namespace App\View\Components;

use App\Models\User;
use Illuminate\View\Component;

class UserWithFamilySelect extends Component
{

    public $userId;
    public $family;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct(int $userId,array $family = [])
    {
        $this->userId = $userId;
        $this->family = $family;
    }


    public function getList()
    {
        $arr = [];
        $user = User::query()->where(['id'=>$this->userId])->first();
        if($user){
            array_push($arr,$this->generateArray($user,__("Main applicant")));
            if(in_array('partner',$this->family) && !empty($user->partner_id)){
                $partner = User::query()->where(['id'=>$user->partner_id])->first();
                if($partner)
                    array_push($arr,$this->generateArray($partner,__("Partner")));
            }
            if(in_array('children',$this->family)){
                $children = User::query()->where(['father_id'=>$user->id])->orWhere(['mother_id' => $user->id])->get();
                if(!empty($children)){
                    foreach ($children as $child){
                        array_push($arr,$this->generateArray($child,__("child")));
                    }
                }

            }
        }
        return $arr;
    }


    private function generateArray($user,$relation){
        return ['id'=>$user->id,'full_name'=>$user->full_name,'relation'=>$relation];
    }
    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.user-with-family-select');
    }
}
