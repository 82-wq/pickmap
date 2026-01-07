<?php

namespace App\View\Components;

use App\Models\Category;
use Illuminate\View\Component;

class CategoryInstallmentList extends Component
{
    public $filter = false;
    public $table = null;
    public $selected = null;
    public $id;
    public $type = null;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($filter,$table,$selected=null,$id = 'category_id',$type = null)
    {
        $this->filter = $filter;
        $this->table = $table;
        $this->type = $type;
        $this->id = $id;
        $this->selected = $selected ? $selected : request()->get('category_id','0');
    }

    public function categoryList()
    {
        $type = $this->type;
        $categories = Category::where(['model_name'=>$this->table])->whereJsonContains('other->type',$type)
            ->orderBy('sort', 'ASC')->get();
        return $categories;
    }


    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('panel.installment.category-installment-list');
    }
}
