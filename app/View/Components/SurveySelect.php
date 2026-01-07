<?php

namespace App\View\Components;

use App\Models\Survey;
use Illuminate\View\Component;

class SurveySelect extends Component
{

    public $filter;
    public $selected;
    public $placeholder;
    public $id;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($filter = false,$selected = null,$placeholder = 'Please choose',$id = 'survey_id')
    {
        $this->filter = (bool)$filter;
        $this->placeholder = $placeholder;
        $this->id = $id;
        $this->selected = $selected ?: request()->get('survey_id',null);
    }

    public function ListSurvey()
    {
        return Survey::query()->orderBy('is_active','DESC')->whereNull('deleted_at')->get();
    }
    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.survey-select');
    }
}
