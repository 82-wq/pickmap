<?php

namespace App\View\Components\Panel\Dashboard;

use App\Models\Installment;
use Illuminate\View\Component;
use function MakeObject;
use function request;
use function view;

class InstallmentDollarCard extends Component
{
    public $installment_type;
    public $unit;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($installment_type = 'installment',$unit = 'Dollar')
    {
        $this->installment_type = $installment_type;
        $this->unit = $unit;
    }

    public function Calculations()
    {
        $List = Installment::Filter(request()->merge(['unit' => $this->unit,'installment_type'=>$this->installment_type]))->get();
        $AllCount = $List->count();
        $UnpaidCount = $List->where('status', 'Unpaid')->count();
        $AskingForPaymentCount = $List->where('status', 'AskingForPayment')->count();
        $PendingCount = $List->where('status', 'Pending')->count();
        $PaidAndReceiptCount = $List->where('status', 'PaidAndReceipt')->count();
        $PaidAndReceiptMoney = $List->where('status', 'PaidAndReceipt')->sum('price');
        $InvoiceAndReceiptCount = $List->where('status', 'InvoiceAndReceipt')->count();
        $InvoiceAndReceiptMoney = $List->where('status', 'InvoiceAndReceipt')->sum('price');
        $InvoiceAndReceiptPercentageToTotal = $AllCount > 0 ? ceil(($InvoiceAndReceiptCount * 100) / $AllCount) : 0;

        return MakeObject([
            'AllCount'                           => $AllCount,
            'UnpaidCount'                        => $UnpaidCount,
            'AskingForPaymentCount'              => $AskingForPaymentCount,
            'PendingCount'                       => $PendingCount,
            'PaidAndReceiptCount'                => $PaidAndReceiptCount,
            'PaidAndReceiptMoney'                => $PaidAndReceiptMoney,
            'InvoiceAndReceiptCount'             => $InvoiceAndReceiptCount,
            'InvoiceAndReceiptMoney'             => $InvoiceAndReceiptMoney,
            'InvoiceAndReceiptPercentageToTotal' => $InvoiceAndReceiptPercentageToTotal,
        ]);
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        $result = $this->Calculations();
        return view('panel.dashboard.installment-dollar-card', ['result' => $result]);
    }
}
