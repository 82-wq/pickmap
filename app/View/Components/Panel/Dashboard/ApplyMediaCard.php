<?php

namespace App\View\Components\Panel\Dashboard;

use App\Models\Apply;
use App\Models\Document;
use App\Models\Media;
use App\Models\UserMedia;
use Illuminate\View\Component;
use function MakeObject;
use function request;
use function view;

class ApplyMediaCard extends Component
{
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }


    public function Calculations()
    {
        $applyId = Apply::Filter(request())->pluck('id')->toArray();
        $List = UserMedia::query()->whereNotNull('apply_id')->whereIn('apply_id',$applyId)->get();

        // need confirm by user medias
        $documentsId = Document::where('need_confirm_by_user', 1)->pluck('id')->toArray();
        $needConfirm = $List->where('status', 'pending')->whereIn('document_id', $documentsId)->count();

        // new & all medias
        $all = $List->count();
        $new = $List->where('status','pending')->count();
        $progressbar = (int)((100 - (($new * 100) / ($all > 0 ? $all : 1))));
        return MakeObject(['all' => $all, 'new'=>$new, 'progressbar'=>$progressbar, 'needConfirm' => $needConfirm]);
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        $result = $this->Calculations();
        return view('panel.dashboard.apply-media-card', ['result' => $result]);
    }
}
