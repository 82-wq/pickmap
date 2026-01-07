<?php

namespace App\View\Components;

use App\Models\Category;
use Illuminate\View\Component;

class CategoryList extends Component
{
    public $filter = false;
    public $table = null;
    public $selected = null;
    public $id;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($filter,$table,$selected=null,$id = 'category_id')
    {
        $this->filter = $filter;
        $this->table = $table;
        $this->id = $id;
        $this->selected = $selected ? $selected : request()->get('category_id','0');
    }

    public function categoryList()
    {
        $categories = Category::where(['model_name'=>$this->table])->orderBy('id', 'ASC')->get();
        return $categories;
    }


    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.category-list');
    }
}
