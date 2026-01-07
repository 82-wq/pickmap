<?php

namespace App\View\Components\Panel\Dashboard;

use App\Models\EvaluatorFee;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use function request;
use function view;

class EvaluatorFeeCard extends Component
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
        $List = EvaluatorFee::Filter(request())->get();
        return ['all'=>$this->financial($List)];
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return View|\Closure|string
     */
    public function render()
    {
        $financial = $this->Calculations();
        return view('panel.dashboard.evaluator-fee-card', $financial);
    }


    public function financial($List)
    {
        $result = [];
        $colors = [];
        $collect = collect($List);

        $Total = $collect->count();
        $Unpaid = $collect->where('status', 'Unpaid')->count();
        $DepositRequest = $collect->where('status', 'DepositRequest')->count();
        $DifficultyPaying = $collect->where('status', 'DifficultyPaying')->count();
        $PaidAndReceipt = $collect->where('status', 'PaidAndReceipt')->count();

        if ($PaidAndReceipt > 0){
            array_push($colors,'#34bb8b');
            $result["PaidAndReceipt"] = $PaidAndReceipt;
        }
        if ($Unpaid > 0){
            array_push($colors,'#a6aab2');
            $result["Unpaid"] = $Unpaid;
        }
        if ($DepositRequest > 0){
            array_push($colors,'#fd7a8c');
            $result["DepositRequest"] = $DepositRequest;
        }
        if ($DifficultyPaying > 0){
            array_push($colors,'#ad253d');
            $result["DifficultyPaying"] = $DifficultyPaying;
        }


        $keys = collect($result)->keys()->map(function ($item) {
            return trans($item);
        });
        $values = collect($result)->values();


        $result["Total"] = $Total;
        $result["Keys"] = $keys;
        $result["Values"] = $values;
        $result["Colors"] = $colors;

        return $result;
    }
}
