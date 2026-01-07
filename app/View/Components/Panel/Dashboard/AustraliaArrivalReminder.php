<?php

namespace App\View\Components\Panel\Dashboard;

use App\Models\ApplyLineup;
use App\Traits\MakeActiveButtonTrait;
use Carbon\Carbon;
use Illuminate\View\Component;
use function request;
use function view;

class AustraliaArrivalReminder extends Component
{
    use MakeActiveButtonTrait;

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
        $current_date = Carbon::now()->days(-1);
        $current_date_plusMonth = Carbon::now()->addMonths(1);
        $result = ApplyLineup::Filter(request())
            ->where(['lineup_id' => 4])
            ->whereBetween('date', [$current_date, $current_date_plusMonth])
            ->with([
                'apply' => function ($q) {
                    $q->with([
                        'user',
                        'apply_medias' => function ($query) {
                            $query->where('document_id', 169);
                        },
                    ]);
                }])
            ->orderBy('date', 'ASC')
            ->get();

        return $result;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('panel.dashboard.australia-arrival-reminder');
    }
}
