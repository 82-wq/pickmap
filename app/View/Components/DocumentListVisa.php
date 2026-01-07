<?php

namespace App\View\Components;

use App\Models\Document;
use Illuminate\View\Component;

class DocumentListVisa extends Component
{
    public $multiple;
    public $id;
    public $isArraySelect;
    public $selected;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($multiple = false,$id = 'document_id',$isArraySelect = false,$selected = null)
    {
        $this->multiple = $multiple ? $multiple : null;
        $this->id = $id;
        $this->isArraySelect = $isArraySelect;
        $this->selected = $selected;
    }

    public function documentList()
    {
        $documents = Document::get();
        return $documents;
    }
    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.document-list-visa');
    }
}
