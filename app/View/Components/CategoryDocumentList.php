<?php

namespace App\View\Components;

use App\Constants\CategoryConstant;
use App\Models\Category;
use Illuminate\View\Component;

class CategoryDocumentList extends Component
{
    public $filter = false;
    public $selected = null;
    public $id;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($filter,$selected=null,$id = 'category_id')
    {
        $this->filter = $filter;
        $this->id = $id;
        $this->selected = $selected ? $selected : request()->get('category_id','0');
    }

    public function categoryList()
    {
        $categories = Category::whereIn('model_name', CategoryConstant::DOCUMENTS)
            ->with(['visas'])
            ->orderBy('id', 'ASC')
            ->get();
        return $categories;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.category-document-list');
    }
}
