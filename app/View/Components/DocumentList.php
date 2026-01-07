<?php

namespace App\View\Components;

use App\Models\Apply;
use App\Models\Document;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\Component;

class DocumentList extends Component
{
    public $apply_id;
    public $id;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($apply_id = null,$id = 'my_multi_select3')
    {
        $this->apply_id = isset($apply_id) ? $apply_id : request()->get('apply_id');
        $this->id = $id;
    }


    public function documentList()
    {
        $apply_id = $this->apply_id;
        $apply = Apply::where('id', $apply_id)->first();
        $visaId = $apply->visa_id;
        $documents = Document::query()->whereHas('visas', function (Builder $query) use ($visaId) {
            $query->where('visa_id', $visaId);
        })->with([
            'media' => function ($q) use ($apply_id) {
                $q->where('apply_id', $apply_id);
            },
        ])->get();
        return $documents;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.document-list');
    }
}
