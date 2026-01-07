<?php

namespace App\View\Components\Panel\Dashboard;

use App\Models\InstallmentLog;
use Illuminate\View\Component;

class InstallmentLogCard extends Component
{
    public $installments;
    public function __construct()
    {
        $this->installments = InstallmentLog::Filter(request())
            ->where('status', 'PaidAndReceipt')
            ->whereNull("done_date")
            ->with(['installment.apply', 'installment.visa', 'installment.user'])
            ->has('installment')
            ->orderBy('date')
            ->get();
    }

    public function render()
    {
        return view('panel.dashboard.installment-log-card');
    }

}
