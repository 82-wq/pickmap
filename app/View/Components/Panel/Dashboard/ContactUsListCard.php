<?php

namespace App\View\Components\Panel\Dashboard;

use App\Models\Contactus;
use App\Traits\MakeActiveButtonTrait;
use App\Traits\MakeHtmlTagTrait;
use App\Traits\MakeSpanColorTrait;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class ContactUsListCard extends Component
{
    use MakeActiveButtonTrait, MakeSpanColorTrait, MakeHtmlTagTrait;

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
        $all = Contactus::Filter(request())->where('status','New')->orderBy('id', 'ASC')->get();
        $data = array();
        if ($all) {
            foreach ($all as $key => $value) {
                $data[] = [
                    'id'                => $value->id,
                    'avatar_url'        => $value->user->avatar_url,
                    'full_name'         => $value->user->full_name,
                    'show_contact_with' => $value->show_contact_with,
                    'context'           => $value->context,
                    'status'            => $this->makeSpan($value->status),
                    'show_created_at'   => $value->show_created_at,
                ];
            }
        }
        return $data;
    }


    /**
     * Get the view / contents that represent the component.
     *
     * @return View|\Closure|string
     */
    public function render()
    {
        return view('panel.dashboard.contact-us-list-card');
    }
}
