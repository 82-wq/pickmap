<?php

namespace App\View\Components\Panel\Dashboard;

use App\Models\Category;
use App\Models\Installment;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use function MakeObject;
use function request;
use function view;

class InstallmentCard extends Component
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
        $financial = [];
        $List = Installment::Filter(request())->get();
        $financial['all'] = $this->financial($List, 'all');
        $financial['visapick'] = $this->financial($List, 'installment');
        $financial['immigration'] = $this->financial($List, 'borrow');
        $financial['thirdparty'] = $this->financial($List, 'thirdparty');
        return $financial;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return View|\Closure|string
     */
    public function render()
    {
        $financial = $this->Calculations();
//        dd($financial);
        return view('panel.dashboard.installment-card', $financial);
    }


    public function financial($List, $type)
    {
        $result = [];
        $colors = [];
        $collect = collect($List);
        if ($type != 'all') {
            $category_ids = Category::query()->whereJsonContains('other', ['type' => $type])->pluck('id');
            $collect = $collect->whereIn('category_id', $category_ids);
        }

        $Total = $collect->count();
        $Unpaid = $collect->where('status', 'Unpaid')->count();
        $AskingForPayment = $collect->where('status', 'AskingForPayment')->count();
        $Pending = $collect->where('status', 'Pending')->count();
        $DifficultyPaying = $collect->where('status', 'DifficultyPaying')->count();
        $PaidAndReceipt = $collect->where('status', 'PaidAndReceipt')->count();
        $InvoiceAndReceipt = $collect->where('status', 'InvoiceAndReceipt')->count();
        $BorrowAndReceipt = $collect->where('status', 'BorrowAndReceipt')->count();
        $PaidThirdParty = $collect->where('status', 'PaidThirdParty')->count();


        if ($InvoiceAndReceipt > 0 && in_array($type,['installment','all'])) {
            array_push($colors,'#34bb8b');
            $result["InvoiceAndReceipt"] = $InvoiceAndReceipt;
        }
        if($BorrowAndReceipt > 0 && in_array($type,['borrow','all'])) {
            array_push($colors,'#34bb8b');
            $result["BorrowAndReceipt"] = $BorrowAndReceipt;
        }
        if($PaidThirdParty > 0 && in_array($type,['thirdparty','all'])) {
            array_push($colors,'#34bb8b');
            $result["PaidThirdParty"] = $PaidThirdParty;
        }
        if ($PaidAndReceipt > 0){
            array_push($colors,'#45a7e8');
            $result["PaidAndReceipt"] = $PaidAndReceipt;
        }
        if ($Unpaid > 0){
            array_push($colors,'#a6aab2');
            $result["Unpaid"] = $Unpaid;
        }
        if ($Pending > 0){
            array_push($colors,'#fd7a8c');
            $result["Pending"] = $Pending;
        }
        if ($AskingForPayment > 0){
            array_push($colors,'#feaf8a');
            $result["AskingForPayment"] = $AskingForPayment;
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
