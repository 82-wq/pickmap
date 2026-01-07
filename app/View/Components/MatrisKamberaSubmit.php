<?php

namespace App\View\Components;

use App\Models\ApplyLineup;
use App\Models\Lineup;
use Illuminate\View\Component;
use function Clue\StreamFilter\fun;

class MatrisKamberaSubmit extends Component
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

    public function listMatrisKambera()
    {
        $CanberraMatrixRegistration = 54;
        $list = ApplyLineup::query()
            ->where([
                'done_date' => null,
                'cronjob' => 'close',
                'lineup_id' => $CanberraMatrixRegistration])
            ->with([
                'apply' => function ($q){
                    $q->with(['user']);
                }
            ])->select(['id','apply_id','lineup_id','date'])->get();
        $array = [];
        if(!empty($list)){
            foreach ($list as $apply_lineup){
                // && $apply_lineup->show_add_month_to_date <= 15
                if($apply_lineup->show_add_month_to_date > 0)
                {
                    array_push($array,$apply_lineup);
                }
            }
        }

        return $array;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.matris-kambera-submit');
    }
}
